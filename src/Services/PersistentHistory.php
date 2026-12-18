<?php
declare(strict_types=1);
namespace Rtc\Services;
use Rtc\Helpers\Json;

final class PersistentHistory {
    private \PDO $db;
    public function __construct(?\PDO $db=null){
        if($db!==null){$this->db=$db;return;}
        $config=is_file(ROOT.'/config/history.local.php')?require ROOT.'/config/history.local.php':[];$host=$config['history_db_host']??'127.0.0.1';
        if(!in_array($host,['127.0.0.1','localhost'],true))throw new \RuntimeException('Histórico: banco permitido apenas nesta máquina.');
        $name=$config['history_db_name']??'calculadora_rtc';
        // Isolated built-in test server only; Apache always uses the configured local database.
        $testName=getenv('RTC_TEST_HISTORY_DATABASE');
        if(PHP_SAPI==='cli-server'&&is_string($testName)&&preg_match('/^rtc_test_[a-f0-9]{16}$/D',$testName))$name=$testName;
        if(!preg_match('/^[A-Za-z0-9_]{1,64}$/D',$name))throw new \RuntimeException('Nome do banco de histórico inválido.');
        try{$this->db=new \PDO('mysql:host='.$host.';port=3306;dbname='.$name.';charset=utf8mb4',(string)($config['history_db_user']??'root'),(string)($config['history_db_password']??''),[\PDO::ATTR_ERRMODE=>\PDO::ERRMODE_EXCEPTION,\PDO::ATTR_EMULATE_PREPARES=>false]);}
        catch(\PDOException $e){throw new \RuntimeException('Histórico indisponível. Inicie o MySQL do XAMPP e instale/configure o banco do projeto.',0,$e);}
    }
    public static function accessKey(array $document):?string {
        $key=$document['operation']['accessKey']??null;
        if(!is_string($key)&&!is_int($key))return null;
        $key=trim((string)$key);if(strlen($key)<44||strlen($key)>128||!preg_match('/^[A-Za-z0-9]+$/D',$key))return null;
        return $key;
    }
    public static function identity(array $document):?string {
        $key=self::accessKey($document);return $key===null?null:hash('sha256',strtoupper($key));
    }
    public function save(array $result):?array {
        if((int)($result['totals']['calculated']??0)<1)return null;
        $key=self::identity($result['document']);
        $stmt=$this->db->prepare('INSERT INTO calculos (documento_hash, calculado_em, ativo, resultado_json) VALUES (?, ?, 1, ?)');
        $stmt->execute([$key,(new \DateTimeImmutable($result['processedAt']))->setTimezone(new \DateTimeZone('UTC'))->format('Y-m-d H:i:s.u'),Json::encode($result)]);
        return ['id'=>$this->db->lastInsertId()];
    }
    public function dashboardSummary():array {
        $now=new \DateTimeImmutable('now',new \DateTimeZone('America/Sao_Paulo'));
        $start=$now->setTime(0,0)->setTimezone(new \DateTimeZone('UTC'));
        $end=$now->setTime(0,0)->modify('+1 day')->setTimezone(new \DateTimeZone('UTC'));
        $query=$this->db->prepare('SELECT COUNT(*) AS total, COALESCE(SUM(calculado_em >= ? AND calculado_em < ?),0) AS today FROM calculos WHERE ativo=1');
        $query->execute([$start->format('Y-m-d H:i:s.u'),$end->format('Y-m-d H:i:s.u')]);$row=$query->fetch(\PDO::FETCH_ASSOC);
        return ['total'=>(string)$row['total'],'today'=>(string)$row['today']];
    }
    public function duplicateCounts(array $keys):array {
        $keys=array_values(array_unique(array_map('strtoupper',array_filter($keys,fn($key)=>is_string($key)&&preg_match('/^[A-Za-z0-9]{44,128}$/D',$key)))));
        if(!$keys)return [];
        $placeholders=implode(',',array_fill(0,count($keys),'?'));
        $key="UPPER(TRIM(JSON_UNQUOTE(JSON_EXTRACT(resultado_json, '$.document.operation.accessKey'))))";
        $stmt=$this->db->prepare("SELECT $key AS access_key, COUNT(*) AS total FROM calculos WHERE ativo=1 AND $key IN ($placeholders) GROUP BY $key");
        $stmt->execute($keys);$out=[];foreach($stmt->fetchAll(\PDO::FETCH_ASSOC) as $row)$out[strtoupper($row['access_key'])]=(int)$row['total'];return $out;
    }
    public function duplicates(array $document):array {
        $key=self::accessKey($document);if($key===null)return [];
        // Existing rows may carry the previous identity hash. Compare their saved keys
        // directly, so old records remain searchable without rewriting history.
        $query=$this->db->query('SELECT id, resultado_json FROM calculos WHERE ativo=1 ORDER BY calculado_em DESC, id DESC');$matches=[];
        while($row=$query->fetch(\PDO::FETCH_ASSOC)){$result=Json::decode($row['resultado_json']);if(($savedKey=self::accessKey($result['document']??[]))!==null&&strtoupper($savedKey)===strtoupper($key)){$matches[]=self::summary($row);if(count($matches)>=50)break;}}
        return $matches;
    }
    public function page(int $page=1,string $search='',string $start='',string $end='',string $dateType='issueDate'):array {
        if($page<1||$page>1000000||mb_strlen($search)>200||!in_array($dateType,['issueDate','calculatedAt'],true))throw new \InvalidArgumentException('Filtros de histórico inválidos.');
        foreach([$start,$end] as $day)if($day!==''&&(!preg_match('/^\d{4}-\d{2}-\d{2}$/D',$day)||!checkdate((int)substr($day,5,2),(int)substr($day,8,2),(int)substr($day,0,4))))throw new \InvalidArgumentException('Data inválida.');
        if($start!==''&&$end!==''&&$start>$end)throw new \InvalidArgumentException('A data inicial deve ser anterior à final.');
        $j=fn($path)=>"COALESCE(JSON_UNQUOTE(JSON_EXTRACT(resultado_json, '$.".$path."')), '')";
        $where=['ativo=1'];$params=[];$date=$j($dateType==='issueDate'?'document.operation.issueDate':'processedAt');
        $local="DATE(CONVERT_TZ(STR_TO_DATE(LEFT($date,19), '%Y-%m-%dT%H:%i:%s'), CASE WHEN RIGHT($date,1)='Z' THEN '+00:00' ELSE SUBSTRING($date,20,6) END, '-03:00'))";
        if($start!==''){$where[]="$local >= ?";$params[]=$start;}if($end!==''){$where[]="$local <= ?";$params[]=$end;}
        if(trim($search)!==''){
            $model=$j('document.operation.model');$number=$j('document.operation.number');
            $label="CASE $model WHEN '55' THEN 'NF-e' WHEN '65' THEN 'NFC-e' WHEN '91' THEN 'NFS-e' WHEN '57' THEN 'CT-e' WHEN '97' THEN 'CT-e Simplificado' WHEN '63' THEN 'BP-e' WHEN '66' THEN 'NF3e' ELSE $model END";
            $fields=[$j('document.issuer.xNome'),$j('document.issuer.CNPJ'),"CONCAT($label, ' ', $number)",$j('document.operation.accessKey'),"DATE_FORMAT($local, '%d/%m/%Y')"];
            $needle=preg_replace('/[^\p{L}\p{N}]/u','',mb_strtolower($search));
            $or=[];foreach($fields as $field){$or[]="REGEXP_REPLACE(LOWER($field), '[^[:alnum:]]', '') COLLATE utf8mb4_unicode_ci LIKE ?";$params[]='%'.$needle.'%';}$where[]='('.implode(' OR ',$or).')';
        }
        $sql=implode(' AND ',$where);$count=$this->db->prepare('SELECT COUNT(*) FROM calculos WHERE '.$sql);$count->execute($params);$total=(int)$count->fetchColumn();$pages=max(1,(int)ceil($total/10));$page=min($page,$pages);$offset=($page-1)*10;
        $query=$this->db->prepare('SELECT id, resultado_json, occurrence, occurrenceCount FROM '.self::rankedRows().' WHERE '.$sql.' ORDER BY calculado_em DESC, id DESC LIMIT 10 OFFSET '.$offset);$query->execute($params);
        return ['records'=>array_map(fn($row)=>self::summary($row),$query->fetchAll(\PDO::FETCH_ASSOC)),'page'=>$page,'pages'=>$pages,'total'=>$total,'pageSize'=>10];
    }
    public function list():array {
        $query=$this->db->query('SELECT id, resultado_json, occurrence, occurrenceCount FROM '.self::rankedRows().' ORDER BY calculado_em DESC, id DESC');
        return array_map(fn($row)=>self::summary($row),$query->fetchAll(\PDO::FETCH_ASSOC));
    }
    private static function rankedRows():string {
        // Classificar antes de filtrar/paginar mantém a numeração cronológica da chave.
        // Hashes legados não substituem a chave original; chaves inválidas não formam grupos.
        $key="UPPER(TRIM(COALESCE(JSON_UNQUOTE(JSON_EXTRACT(resultado_json, '$.document.operation.accessKey')), '')))";
        $partition="CASE WHEN $key REGEXP '^[A-Z0-9]{44,128}$' THEN $key ELSE CONCAT('#', id) END";
        return '(SELECT id, resultado_json, calculado_em, ativo, ROW_NUMBER() OVER (PARTITION BY '.$partition.' ORDER BY calculado_em ASC, id ASC) AS occurrence, COUNT(*) OVER (PARTITION BY '.$partition.') AS occurrenceCount FROM calculos WHERE ativo=1) ranked_history';
    }
    private static function summary(array $row):array {
        $r=Json::decode($row['resultado_json']);$d=$r['document'];$op=$d['operation'];$source=$d['sourceTotals']??[];$model=(string)($op['model']??'55');
        $original=match($model){'97'=>$source['CTeSimplificado']['total']['vTotDFe']??$source['CTeSimplificado']['total']['vTPrest']??null,'63'=>$source['BPe']['vTotDFe']??$source['BPe']['infValorBPe']['vBP']??null,'91'=>$source['NFSe']['IBSCBS']['totCIBS']['vTotNF']??null,'57'=>$source['CTe']['vTotDFe']??$source['CTe']['vPrest']['vTPrest']??null,'66'=>$source['NF3e']['vTotDFe']??$source['NF3e']['vNF']??null,default=>$source['vNFTot']??$source['ICMSTot']['vNF']??null};
        return ['id'=>(string)$row['id'],'occurrence'=>(string)($row['occurrence']??'1'),'occurrenceCount'=>(string)($row['occurrenceCount']??'1'),'model'=>$model,'number'=>$op['number']??'','series'=>$op['series']??'','accessKey'=>self::accessKey($d),'issueDate'=>$op['issueDate']??null,'calculatedAt'=>$r['processedAt']??null,'issuerCnpj'=>$d['issuer']['CNPJ']??null,'issuerName'=>$d['issuer']['xNome']??null,'productValue'=>$r['totals']['productValue']??null,'invoiceTotal'=>$original,'ibsCbs'=>$r['totals']['ibsCbs']??null,'total'=>$r['totals']['total']??null,'complete'=>$r['totals']['complete']??false,'engine'=>$r['engine']['versaoApp']??null];
    }
    public function get(string $id):array {
        self::checkId($id);$stmt=$this->db->prepare('SELECT resultado_json FROM calculos WHERE id=? AND ativo=1');$stmt->execute([$id]);$row=$stmt->fetch(\PDO::FETCH_ASSOC);
        if(!$row)throw new \InvalidArgumentException('Cálculo não encontrado ou desativado.');return Json::decode($row['resultado_json']);
    }
    public function deactivate(array $ids):int {
        if(!$ids||count($ids)>50||!array_is_list($ids))throw new \InvalidArgumentException('Selecione de 1 a 50 cálculos.');
        foreach($ids as $id)self::checkId($id);$ids=array_values(array_unique($ids));
        $this->db->beginTransaction();try{
            $select=$this->db->prepare('SELECT ativo FROM calculos WHERE id=? FOR UPDATE');foreach($ids as $id){$select->execute([$id]);if((string)$select->fetchColumn()!=='1')throw new \InvalidArgumentException('Cálculo não encontrado ou já desativado. Atualize a lista.');}
            $update=$this->db->prepare('UPDATE calculos SET ativo=0, desativado_em=UTC_TIMESTAMP(6) WHERE id=? AND ativo=1');foreach($ids as $id)$update->execute([$id]);$this->db->commit();return count($ids);
        }catch(\Throwable $e){$this->db->rollBack();throw $e;}
    }
    private static function checkId(mixed $id):void {if(!is_string($id)||!preg_match('/^[1-9][0-9]{0,19}$/D',$id)||(strlen($id)===20&&strcmp($id,'18446744073709551615')>0))throw new \InvalidArgumentException('Identificador inválido.');}
}
