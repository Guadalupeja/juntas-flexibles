const fs=require('node:fs'),vm=require('node:vm'),assert=require('node:assert/strict');
const text=fs.readFileSync(__dirname+'/../resources/views/components/cotiza-esta-junta.blade.php','utf8');
const code=text.match(/<script>([\s\S]*?)<\/script>/)[1].replace(/\{\{ route\('cotiza.junta'\) \}\}/g,'/mock');
let passed=0;
async function run(status,data,expected,broken=false){
 let calls=0;const window={dataLayer:broken?{push(){throw Error('mock')}}:[]};
 const context=vm.createContext({window,document:{querySelector(){return {getAttribute(){return 'mock'}}}},fetch:async()=>{calls++;return {ok:status>=200&&status<300,json:async()=>data}}});
 vm.runInContext(code,context);const form=context.cotizaEstaJunta({});await form.enviar();
 assert.equal(form.sent,expected);if(!broken)assert.equal(window.dataLayer.length,expected?1:0);
 if(expected){if(!broken){assert.equal(window.dataLayer[0].transaction_id,'JEX-17');assert.deepEqual(Object.keys(window.dataLayer[0]).sort(),['event','lead_source','transaction_id']);}await form.enviar();assert.equal(calls,1);}
 passed++;
}
(async()=>{
 await run(200,{ok:true,request_id:17},true);
 for(const request_id of [undefined,null,'17',0,-1,1.5,Number.MAX_SAFE_INTEGER+1])await run(200,{ok:true,request_id},false);
 for(const ok of [undefined,false,1,'true'])await run(200,{ok,request_id:17},false);
 for(const status of [422,500,503])await run(status,{ok:true,request_id:17},false);
 await run(200,null,false);await run(200,{ok:true,request_id:17},true,true);
 console.log('NATIVE_RESPONSE_CASES='+passed+' PASS; REAL_SUBMISSIONS=0; EMAILS_SENT=0');
})().catch(e=>{console.error(e);process.exitCode=1});
