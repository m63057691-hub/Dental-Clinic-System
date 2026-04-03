// ===============================
// Confirm Delete
// ===============================
function confirmDelete(message = "Are you sure you want to delete this item?"){
    return confirm(message);
}


// ===============================
// Table Search
// ===============================
function searchTable(inputId, tableId){
    let input = document.getElementById(inputId).value.toLowerCase();
    let rows = document.querySelectorAll(`#${tableId} tbody tr`);

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(input) ? "" : "none";
    });
}


// ===============================
// Form Validation
// ===============================
function validateRequired(fields){
    for(let i=0;i<fields.length;i++){
        let field = document.getElementById(fields[i]);

        if(field && field.value.trim() === ""){
            alert("Please fill all required fields");
            field.focus();
            return false;
        }
    }
    return true;
}


// ===============================
// Sidebar Toggle
// ===============================
function toggleSidebar(){
    let sidebar = document.getElementById("sidebar");
    let main = document.getElementById("main");

    if(sidebar){
        sidebar.classList.toggle("active");
    }

    if(main){
        main.classList.toggle("expand");
    }
}


// ===============================
// Show Success Message
// ===============================
function showMessage(text){
    let msg = document.createElement("div");

    msg.innerText = text;
    msg.style.position = "fixed";
    msg.style.top = "20px";
    msg.style.right = "20px";
    msg.style.background = "#28a745";
    msg.style.color = "white";
    msg.style.padding = "10px 20px";
    msg.style.borderRadius = "5px";
    msg.style.zIndex = "999";

    document.body.appendChild(msg);

    setTimeout(()=>{
        msg.remove();
    },3000);
}


// ===============================
// Prevent Past Dates
// ===============================
function setMinDate(inputId){
    let dateInput = document.getElementById(inputId);

    if(dateInput){
        dateInput.min = new Date().toISOString().split("T")[0];
    }
}


// ===============================
// Auto Close Alerts
// ===============================
function autoCloseAlerts(){
    let alerts = document.querySelectorAll(".alert");

    alerts.forEach(alert=>{
        setTimeout(()=>{
            alert.style.display = "none";
        },3000);
    });
}


// ===============================
// Loading Button
// ===============================
function loadingButton(btn){
    btn.innerHTML = "Loading...";
    btn.disabled = true;
}


// ===============================
// Page Load Functions
// ===============================
window.onload = function(){

    autoCloseAlerts();

    let dateInputs = document.querySelectorAll(".date-input");

    dateInputs.forEach(input=>{
        input.min = new Date().toISOString().split("T")[0];
    });

}
function toggleDarkMode(){

    document.body.classList.toggle("dark-mode");

}
function revealOnScroll(){

let elements = document.querySelectorAll(".reveal");

elements.forEach(el=>{

let windowHeight = window.innerHeight;
let elementTop = el.getBoundingClientRect().top;

if(elementTop < windowHeight - 100){
el.classList.add("active");
}

});

}

window.addEventListener("scroll", revealOnScroll);
window.onload = function(){

startCounters();

}
