<?php //it shows lannguage switcher dropdown
?>
<div class="lang-switcher">
    <span class="lang-icon">&#127760;</span>
    <select onchange="changeLanguage(this.value)">
        <option value="en" <?php echo ($_SESSION['lang'] == 'en') ? 'selected' : ''; ?>>
            English
        </option>
        <option value="zu" <?php echo ($_SESSION['lang'] == 'zu') ? 'selected' : ''; ?>>
            isiZulu
        </option>
        <option value="af" <?php echo ($_SESSION['lang'] == 'af') ? 'selected' : ''; ?>>
            Afrikaans
        </option>
        <option value="st" <?php echo ($_SESSION['lang'] == 'st') ? 'selected' : ''; ?>>
            Sesotho
        </option>
    </select>
</div>

<script>
function changeLanguage(langCode) {
    window.location.href = '?lang=' + langCode;
}
</script>