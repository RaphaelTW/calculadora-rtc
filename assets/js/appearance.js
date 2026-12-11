'use strict';
function applyAppearance(value){
 const allowed=['light','dark','contrast'];
 if(!allowed.includes(value))value='light';
 document.documentElement.dataset.appearance=value;
 document.documentElement.dataset.bsTheme=value==='light'?'light':'dark';
 try{localStorage.setItem('rtc.appearance',value);}catch{}
 return value;
}
try{applyAppearance(localStorage.getItem('rtc.appearance')||(window.matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light'));}catch{applyAppearance('light');}
