<script
  src="https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit"
  async
  defer></script>
<div id="turnstile-widget"></div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    var siteKey = <?php echo json_encode((string)$siteKey); ?>;

    var checkTurnstile = setInterval(function() {
      if (typeof turnstile !== 'undefined') {
        clearInterval(checkTurnstile);
        turnstile.render('#turnstile-widget', {
          sitekey: siteKey,
          theme: 'light'
        });
      }
    }, 100);
  });
</script>