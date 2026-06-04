        <div id="toast" class="toast" hidden></div>
    </div>
</div>
<script>
    window.REACTOR_CHARTS = <?= json_encode($charts ?? null, JSON_UNESCAPED_UNICODE) ?>;
</script>
<script src="assets/js/app.js"></script>
</body>
</html>
