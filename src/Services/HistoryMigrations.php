<?php
declare(strict_types=1);
namespace Rtc\Services;

final class HistoryMigrations {
    public static function apply(\PDO $db):array {
        $lock='rtc_migrate_'.hash('sha256',(string)$db->query('SELECT DATABASE()')->fetchColumn());
        $lock=substr($lock,0,64);
        $stmt=$db->prepare('SELECT GET_LOCK(?, 10)');$stmt->execute([$lock]);
        if((string)$stmt->fetchColumn()!=='1')throw new \RuntimeException('Outra migração está em andamento. Tente novamente.');
        try {
            $db->exec('CREATE TABLE IF NOT EXISTS schema_migrations (version VARCHAR(100) CHARACTER SET ascii COLLATE ascii_bin NOT NULL PRIMARY KEY, checksum CHAR(64) CHARACTER SET ascii NOT NULL, aplicado_em DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)) ENGINE=InnoDB');
            $done=$db->query('SELECT version, checksum FROM schema_migrations')->fetchAll(\PDO::FETCH_KEY_PAIR);$applied=[];
            $files=glob(ROOT.'/database/migrations/*.sql');sort($files,SORT_STRING);
            foreach($files as $file){
                $version=basename($file);$raw=file_get_contents($file);$sql=str_replace("\r\n","\n",$raw);$sql=preg_replace('/^\xEF\xBB\xBF/','',$sql);$hash=hash('sha256',$sql);
                if(isset($done[$version])){if(!hash_equals($done[$version],$hash)){if(!hash_equals($done[$version],hash('sha256',$raw)))throw new \RuntimeException('Migração aplicada foi alterada: '.$version);$stmt=$db->prepare('UPDATE schema_migrations SET checksum=? WHERE version=?');$stmt->execute([$hash,$version]);}continue;}
                // DDL faz commit implícito no MySQL. Reconhece execução concluída
                // caso o processo tenha sido interrompido antes de registrar o checksum.
                $completed=false;
                if(str_starts_with($version,'002_')){
                    $columns=$db->query("SELECT COLUMN_NAME, DATA_TYPE, EXTRA FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='calculos'")->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);
                    $completed=isset($columns['legacy_id'])&&($columns['id']['DATA_TYPE']??'')==='bigint'&&str_contains($columns['id']['EXTRA']??'','auto_increment');
                }
                if(str_starts_with($version,'003_')){
                    $constraints=$db->query("SELECT CONSTRAINT_NAME FROM information_schema.TABLE_CONSTRAINTS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='calculos' AND CONSTRAINT_TYPE='CHECK'")->fetchAll(\PDO::FETCH_COLUMN);
                    $completed=in_array('chk_calculos_ativo',$constraints,true)&&in_array('chk_calculos_json',$constraints,true);
                }
                if(str_starts_with($version,'004_')){$count=$db->query("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='calculos' AND COLUMN_NAME='legacy_id'")->fetchColumn();$completed=(int)$count===0;}
                if(!$completed)$db->exec($sql);
                $stmt=$db->prepare('INSERT INTO schema_migrations (version,checksum) VALUES (?,?)');$stmt->execute([$version,$hash]);$applied[]=$version;
            }
            return $applied;
        } finally {$stmt=$db->prepare('SELECT RELEASE_LOCK(?)');$stmt->execute([$lock]);}
    }
}
