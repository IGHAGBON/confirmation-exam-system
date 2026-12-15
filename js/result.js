/* =====================================
   Confirmation Examination System
   Result Controller
===================================== */


// Get Saved Result

let examResult =
JSON.parse(localStorage.getItem("examResult"));




// Check Result Availability

if(!examResult){


    alert(
        "No examination result found."
    );


    window.location.href =
    "index.html";


}





// Display Result Information


document.getElementById("resultName")
.innerHTML =
examResult.candidate;



document.getElementById("resultId")
.innerHTML =
examResult.id;



document.getElementById("totalQuestions")
.innerHTML =
examResult.totalQuestions;



document.getElementById("score")
.innerHTML =
examResult.score;



document.getElementById("percentage")
.innerHTML =
examResult.percentage + "%";





// Display Status


let statusBox =
document.getElementById("status");



if(examResult.status === "PASS"){



    statusBox.innerHTML =
    "PASS";


    statusBox.style.background =
    "#c8e6c9";


    statusBox.style.color =
    "#2e7d32";



}

else{



    statusBox.innerHTML =
    "FAIL";


    statusBox.style.background =
    "#ffcdd2";


    statusBox.style.color =
    "#c62828";


}







// Print Result Function


function printResult(){


    window.print();


}





// Make Print Function Available

window.printResult =
printResult;








// Logout Function


document
.getElementById("logoutBtn")
.addEventListener(
"click",
function(){


    let confirmLogout =
    confirm(
        "Are you sure you want to logout?"
    );



    if(confirmLogout){


        localStorage.removeItem("candidate");


        localStorage.removeItem("examResult");



        window.location.href =
        "index.html";


    }



});