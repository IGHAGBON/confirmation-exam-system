/* =====================================
   Confirmation Examination System
   Exam Controller
===================================== */


// Check Candidate Login

let candidate =
JSON.parse(localStorage.getItem("candidate"));


if(!candidate){

    window.location.href = "index.html";

}



// Display Candidate Information

document.getElementById("candidateName").innerHTML =
candidate.name;


document.getElementById("candidateId").innerHTML =
"ID: " + candidate.id;




// Exam Variables

let currentQuestion = 0;

let userAnswers = [];



// Create Empty Answer Storage

questions.forEach(() => {

    userAnswers.push(null);

});





// Load Question

function loadQuestion(){


    let question =
    questions[currentQuestion];



    document.getElementById("questionNumber")
    .innerHTML =
    currentQuestion + 1;



    document.getElementById("questionText")
    .innerHTML =
    question.question;




    let optionsHTML = "";



    question.options.forEach(
        function(option,index){


        let checked = "";



        if(userAnswers[currentQuestion] === index){

            checked = "checked";

        }



        optionsHTML += `

        <label class="option">

            <input 
            type="radio"
            name="answer"
            value="${index}"
            ${checked}>

            ${option}

        </label>

        `;


    });



    document.getElementById("options")
    .innerHTML =
    optionsHTML;



    updateButtons();


    updateQuestionPalette();


}





// Save Selected Answer

document.addEventListener(
"change",
function(event){


    if(event.target.name === "answer"){


        userAnswers[currentQuestion] =
        Number(event.target.value);



        updateQuestionPalette();


    }


});






// Next Question

document
.getElementById("nextBtn")
.addEventListener(
"click",
function(){


    if(currentQuestion < questions.length - 1){


        currentQuestion++;

        loadQuestion();


    }


});






// Previous Question

document
.getElementById("previousBtn")
.addEventListener(
"click",
function(){


    if(currentQuestion > 0){


        currentQuestion--;

        loadQuestion();


    }


});







// Question Navigation

function createQuestionNumbers(){


    let numbers = "";


    questions.forEach(
        function(question,index){


        numbers += `

        <button 
        class="question-number"
        onclick="goToQuestion(${index})">

        ${index + 1}

        </button>

        `;


    });



    document.getElementById("questionNumbers")
    .innerHTML =
    numbers;


}




// Jump To Question

function goToQuestion(number){


    currentQuestion = number;

    loadQuestion();


}





// Make Function Available Globally

window.goToQuestion =
goToQuestion;






// Update Question Buttons

function updateQuestionPalette(){


    let buttons =
    document.querySelectorAll(".question-number");



    buttons.forEach(
        function(button,index){


        button.classList.remove("active");

        button.classList.remove("answered");



        if(index === currentQuestion){

            button.classList.add("active");

        }



        if(userAnswers[index] !== null){

            button.classList.add("answered");

        }



    });


}







// Previous / Next Button Control

function updateButtons(){


    let previous =
    document.getElementById("previousBtn");


    let next =
    document.getElementById("nextBtn");



    if(currentQuestion === 0){

        previous.disabled = true;

    }

    else{

        previous.disabled = false;

    }




    if(currentQuestion === questions.length - 1){

        next.disabled = true;

    }

    else{

        next.disabled = false;

    }


}






// Submit Examination

document
.getElementById("submitExam")
.addEventListener(
"click",
function(){


    let confirmSubmit =
    confirm(
    "Are you sure you want to submit your examination?"
    );



    if(confirmSubmit){


        calculateResult();


    }



});







// Calculate Result

function calculateResult(){


    let score = 0;



    questions.forEach(
        function(question,index){


        if(userAnswers[index] === question.answer){

            score++;

        }


    });





    let percentage =
    (score / questions.length) * 100;




    let result = {


        candidate:
        candidate.name,


        id:
        candidate.id,


        totalQuestions:
        questions.length,


        score:
        score,


        percentage:
        percentage.toFixed(2),


        status:
        percentage >= 50 ?
        "PASS" :
        "FAIL"


    };





    localStorage.setItem(
        "examResult",
        JSON.stringify(result)
    );



    window.location.href =
    "result.html";



}







// Start Examination

createQuestionNumbers();

loadQuestion();