</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

<script>

const sidebar=document.getElementById("sidebar");
const overlay=document.getElementById("sidebarOverlay");
const toggle=document.getElementById("menuToggle");

toggle.onclick=function(){

    sidebar.classList.toggle("show");
    overlay.classList.toggle("show");

}

overlay.onclick=function(){

    sidebar.classList.remove("show");
    overlay.classList.remove("show");

}

</script>

</body>

</html>