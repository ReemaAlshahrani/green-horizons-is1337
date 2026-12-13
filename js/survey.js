var surveyForm;
var surveySubmitBtn;
var feedbackInput;
var selectionStatus;
var surveyMessage;
var awarenessLevel;

function start()
{
    var i;
    var inputs;

    surveyForm = document.getElementById( "surveyForm" );
    surveySubmitBtn = document.getElementById( "surveySubmitBtn" );
    feedbackInput = document.getElementById( "writtenFeedback" );
    selectionStatus = document.getElementById( "selectionStatus" );
    surveyMessage = document.getElementById( "surveyMessage" );
    awarenessLevel = document.getElementById( "awarenessLevel" );

    inputs = document.getElementsByTagName( "input" );

    for ( i = 0; i < inputs.length; ++i )
    {
        if ( inputs[ i ].type === "checkbox" )
        {
            inputs[ i ].addEventListener( "change", handleSelectionChange, false );
        }
    }

    feedbackInput.addEventListener( "input", handleFeedbackInput, false );
    surveySubmitBtn.addEventListener( "click", handleSubmitClick, false );
    surveyForm.addEventListener( "submit", handleSurveySubmit, false );

    handleSelectionChange();
}

function isNothingChecked()
{
    var inputs;
    var i;

    inputs = document.getElementsByTagName( "input" );

    for ( i = 0; i < inputs.length; ++i )
    {
        if ( inputs[ i ].type === "checkbox" && inputs[ i ].checked )
        {
            return false;
        }
    }

    return true;
}

function handleSelectionChange()
{
    if ( isNothingChecked() )
    {
        selectionStatus.innerHTML = "<p>Please select at least one environmental topic or sustainable practice.</p>";
    }
    else
    {
        selectionStatus.innerHTML = "<p>Selection confirmed.</p>";
    }
}

function handleFeedbackInput()
{
    if ( feedbackInput.value !== "" )
    {
        surveyMessage.innerHTML = "";
    }
}

function validateSurvey()
{
    if ( isNothingChecked() )
    {
        surveyMessage.innerHTML = "<p>Please select at least one environmental topic or sustainable practice.</p>";
        return false;
    }

    if ( awarenessLevel.value === "" )
    {
        surveyMessage.innerHTML = "<p>Please select your sustainability awareness level.</p>";
        return false;
    }

    if ( feedbackInput.value === "" )
    {
        surveyMessage.innerHTML = "<p>Please enter your written feedback.</p>";
        return false;
    }

    surveyMessage.innerHTML = "<p>Thank you for completing the Green Horizons environmental awareness survey.</p>";
    return true;
}

 function handleSubmitClick( event )
{
    if ( !validateSurvey() )
    {
        event.preventDefault();
    }
}

function handleSurveySubmit( event )
{
    if ( !validateSurvey() )
    {
        event.preventDefault();
    }
}

window.addEventListener( "load", start, false );