/* =====================================
   Confirmation Examination System
   Examination Timer
===================================== */


// Examination Duration
// 60 minutes = 3600 seconds

let examTime = 60 * 60;



// Timer Element

let timerDisplay =
document.getElementById("timer");




// Start Countdown

let countdown =
setInterval(function(){



    let minutes =
    Math.floor(examTime / 60);



    let seconds =
    examTime % 60;



    // Format Seconds

    seconds =
    seconds < 10 ?
    "0" + seconds :
    seconds;



    // Display Time

    timerDisplay.innerHTML =
    minutes + ":" + seconds;





    // Change Color When Time Is Low

    if(examTime <= 300){

        timerDisplay.style.color = "red";

    }




    // Time Finished

    if(examTime <= 0){


        clearInterval(countdown);



        alert(
            "Time is over. Your examination will be submitted automatically."
        );



        submitExamAutomatically();



    }



    examTime--;



},1000);






// Auto Submit Function

function submitExamAutomatically(){



    let score = 0;



    questions.forEach(
        function(question,index){


            if(userAnswers[index] === question.answer){

                score++;

            }


        }
    );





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