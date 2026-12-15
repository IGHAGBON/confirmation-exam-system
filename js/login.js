/* =====================================
   Confirmation Examination System
   Login Script
===================================== */


// Sample Candidate Database
// This will later be replaced with PHP/MySQL authentication

const candidates = [

    {
        id: "CONF001",
        password: "12345",
        name: "John Peter",
        parish: "St. Peter Catholic Church"
    },

    {
        id: "CONF002",
        password: "12345",
        name: "Mary Joseph",
        parish: "Holy Family Catholic Church"
    },

    {
        id: "CONF003",
        password: "12345",
        name: "David Paul",
        parish: "St. Joseph Catholic Church"
    }

];



// Login Form

document
.getElementById("loginForm")
.addEventListener("submit", function(event){


    event.preventDefault();



    // Get Input Values

    let candidateId =
    document.getElementById("candidateId").value.trim();


    let password =
    document.getElementById("password").value.trim();


    let parish =
    document.getElementById("parish").value;



    let message =
    document.getElementById("message");



    // Empty Field Validation

    if(candidateId === "" ||
       password === "" ||
       parish === ""){


        message.style.color = "red";

        message.innerHTML =
        "Please complete all fields.";

        return;

    }




    // Check Candidate Details

    let candidate =
    candidates.find(function(user){


        return (

            user.id === candidateId &&
            user.password === password &&
            user.parish === parish

        );


    });



    if(candidate){


        // Save Candidate Information

        localStorage.setItem(
            "candidate",
            JSON.stringify(candidate)
        );


        message.style.color = "green";

        message.innerHTML =
        "Login successful. Redirecting...";



        setTimeout(function(){


            window.location.href =
            "dashboard.html";


        },1500);



    }

    else{


        message.style.color = "red";


        message.innerHTML =
        "Invalid Candidate ID, Password or Parish.";


    }



});