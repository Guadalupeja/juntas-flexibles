{{-- JEX_HUBSPOT_LEAD_V1: solo confirmaciones de HubSpot, sin datos personales. --}}
<script>
(function (w) {
  'use strict';
  if (w.JexHubspotLead) return;

  var allowedFormId = 'e391047b-0ba7-411a-85bc-4c528141e149';
  var sequence = 0;

  w.JexHubspotLead = {
    createCallback: function (formId) {
      var reported = false;
      return function () {
        if (reported || String(formId).toLowerCase() !== allowedFormId) return;
        // Una confirmación por instancia renderizada. No inspeccionar $form ni submissionValues.
        reported = true;
        try {
          w.dataLayer = w.dataLayer || [];
          w.dataLayer.push({
            event: 'jex_lead_success',
            form_id: allowedFormId,
            portal_id: '7547674',
            lead_source: 'hubspot_form',
            transaction_id: 'jex-hs-' + Date.now().toString(36) + '-' + (++sequence) + '-' + Math.random().toString(36).slice(2, 10)
          });
        } catch (error) {
          // La medición no debe interrumpir la confirmación ni la redirección del formulario.
          reported = false;
        }
      };
    }
  };
})(window);
</script>
