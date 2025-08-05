<div class="theme-switcher">
    <button onclick="toggleTheme()">🌗</button>
    <select onchange="changeColor(this.value)">
        <option value="blue">Blue</option>
        <option value="green">Green</option>
        <option value="purple">Purple</option>
        <!-- ...more -->
    </select>
    <button onclick="switchDir()">LTR/RTL</button>
    <select onchange="window.location='?lang='+this.value">
        <option value="en" @if(app()->getLocale()=='en')selected @endif>English</option>
        <option value="bn" @if(app()->getLocale()=='bn')selected @endif>বাংলা</option>
    </select>
</div>
<script>
function toggleTheme() {
    // Ajax or localStorage logic to toggle dark/light
}
function changeColor(color) {
    // Ajax or localStorage logic to change color theme
}
function switchDir() {
    // Ajax or localStorage logic to toggle LTR/RTL
}
</script>
