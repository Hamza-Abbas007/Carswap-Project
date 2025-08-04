<!-- start Simple Custom CSS and JS -->
<script type="text/javascript">
 
document.addEventListener("DOMContentLoaded", function () {
    // Check if the user is on mobile (screen width or user agent)
    let isMobile = window.innerWidth <= 768 || /iPhone|iPad|iPod|Android/i.test(navigator.userAgent);

    if (isMobile && window.location.pathname === "/osszehasonlitas/") {
        let popup = document.createElement("div");
        popup.innerHTML = `
         <div id="custom-popup" style="
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: rgba(0, 0, 0, 0.8); 
    color: #f9f9f9; 
    padding: 40px 30px; 
    width: 75%; 
    max-width: 450px; 
    border-radius: 20px; 
    text-align: center;
    z-index: 9999;
    font-size: 20px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5); 
    font-family: 'Arial', sans-serif; 
    line-height: 1.8; 
">

    <p>Kérjük, fordítsa el a telefonját vízszintes helyzetbe a jobb megjelenítés érdekében.</p>
    <br><br>

    <div style="display: flex; justify-content: center; align-items: center; margin-top: 20px;">
        <button id="close-popup" style="
            background: #003E21; 
            color: white;
            border: none;
            padding: 14px 35px;
            cursor: pointer;
            border-radius: 25px; 
            font-size: 16px;
            font-weight: bold;
            transition: background-color 0.3s ease, transform 0.2s ease; 
            display: inline-block;
        " onmouseover="this.style.backgroundColor='#3a97b9';" onmouseout="this.style.backgroundColor='#4ABAEC';">
            Rendben
        </button>
    </div>
</div>


        `;

        document.body.appendChild(popup);

        document.getElementById("close-popup").addEventListener("click", function () {
            document.getElementById("custom-popup").remove();
        });
    }
});
</script>
<!-- end Simple Custom CSS and JS -->
