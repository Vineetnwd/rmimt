<?php
// admin/footer.php
// Unified footer layout for the administrative panel
?>
    </div> <!-- Close page-content -->
</div> <!-- Close admin-main -->

<?php if (isset($extraFooter)): echo $extraFooter; endif; ?>
<script>
$(document).ready(function() {
    $('select').select2({
        width: '100%'
    });
});
</script>
</body>
</html>
