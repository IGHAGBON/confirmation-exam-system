/* =====================================
   Candidate Dashboard Script
===================================== */


// Retrieve Candidate Data

let candidate =
JSON.parse(localStorage.getItem("candidate"));



// Check Login

if(!candidate){

    window.location.href = "index.html";

}



// Display Candidate Information

document.getElementById("candidateName")
.innerHTML = candidate.name;


document.getElementById("candidateId")
.innerHTML = candidate.id;


document.getElementById("candidateParish")
.innerHTML = candidate.parish;




// Start Examination

document
.getElementById("startExam")
.addEventListener("click", function(){


    window.location.href =
    "exam.html";


});




// Logout

document
.getElementById("logout")
.addEventListener("click", function(){


    localStorage.removeItem("candidate");


    window.location.href =
    "index.html";


});