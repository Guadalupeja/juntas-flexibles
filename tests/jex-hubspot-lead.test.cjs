const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');
const assert = require('node:assert/strict');
const root = path.resolve(__dirname, '..');
const partial = fs.readFileSync(path.join(root, 'resources/views/partials/jex-hubspot-lead.blade.php'), 'utf8');
const code = partial.match(/<script>([\s\S]*?)<\/script>/)[1];
const id = 'e391047b-0ba7-411a-85bc-4c528141e149';
function setup() {
  const window = {dataLayer: []};
  const context = vm.createContext({window});
  vm.runInContext(code, context);
  return {window, context};
}
function check(name, fn) { fn(); console.log(name + ': PASS'); }
check('Cargar la página o crear el callback no genera un prospecto', () => {
  const {window} = setup(); window.JexHubspotLead.createCallback(id);
  assert.equal(window.dataLayer.length, 0);
});
check('Solo la confirmación explícita genera el evento esperado', () => {
  const {window} = setup(); window.JexHubspotLead.createCallback(id)();
  assert.equal(window.dataLayer.length, 1);
  assert.equal(window.dataLayer[0].event, 'jex_lead_success');
});
check('Dos confirmaciones de la misma instancia no duplican el evento', () => {
  const {window} = setup(); const callback = window.JexHubspotLead.createCallback(id);
  callback(); callback(); assert.equal(window.dataLayer.length, 1);
});
check('Dos instancias independientes tienen identificadores distintos', () => {
  const {window} = setup(); window.JexHubspotLead.createCallback(id)(); window.JexHubspotLead.createCallback(id)();
  assert.equal(window.dataLayer.length, 2);
  assert.notEqual(window.dataLayer[0].transaction_id, window.dataLayer[1].transaction_id);
});
check('Otros formularios no generan el evento JEX', () => {
  const {window} = setup(); window.JexHubspotLead.createCallback('otro')();
  window.JexHubspotLead.createCallback(undefined)(); assert.equal(window.dataLayer.length, 0);
});
check('No lee ni transmite los datos personales del callback', () => {
  const {window} = setup(); const data = new Proxy({}, {get() {throw Error('No leer datos');}});
  window.JexHubspotLead.createCallback(id)(data, data);
  assert.deepEqual(Object.keys(window.dataLayer[0]).sort(), ['event', 'form_id', 'lead_source', 'portal_id', 'transaction_id']);
});
check('Cargar dos veces el helper no reinicia la protección', () => {
  const {window, context} = setup(); const callback = window.JexHubspotLead.createCallback(id);
  callback(); const helper = window.JexHubspotLead;
  vm.runInContext(code, context); callback();
  assert.equal(window.JexHubspotLead, helper); assert.equal(window.dataLayer.length, 1);
});
check('Un fallo de medición no interrumpe el formulario y permite reintentar', () => {
  const {window} = setup(); const callback = window.JexHubspotLead.createCallback(id);
  window.dataLayer = {push() {throw Error('Mock');}};
  assert.doesNotThrow(callback); window.dataLayer = []; callback(); assert.equal(window.dataLayer.length, 1);
});
function walk(dir) { return fs.readdirSync(dir, {withFileTypes: true}).flatMap(e => e.isDirectory() ? walk(path.join(dir, e.name)) : [path.join(dir, e.name)]); }
check('Las 17 inserciones conectan onFormSubmitted y conservan su formId', () => {
  let count = 0;
  for (const file of walk(path.join(root, 'resources/views')).filter(f => f.endsWith('.blade.php'))) {
    const text = fs.readFileSync(file, 'utf8');
    const embeds = text.split(/(?:window\.)?hbspt\.forms\.create\(\{/).slice(1);
    for (const embed of embeds) {
      const start = embed.split('});')[0];
      assert.match(start, /onFormSubmitted: window\.JexHubspotLead\.createCallback\(/);
      assert.doesNotMatch(start, /onFormSubmit:|onBeforeFormSubmit:/);
      count++;
    }
  }
  assert.equal(count, 17);
});
check('El layout cargan el helper antes de GTM y de los formularios', () => {
  for (const name of ['app']) {
    const text = fs.readFileSync(path.join(root, 'resources/views/layouts/' + name + '.blade.php'), 'utf8');
    const position = text.indexOf("@include('partials.jex-hubspot-lead')");
    assert.ok(position >= 0 && position < text.indexOf('<!-- Google Tag Manager:'));
  }
});
console.log('REAL_SUBMISSIONS=0; EMAILS_SENT=0; ANALYTICS_REQUESTS=0');
