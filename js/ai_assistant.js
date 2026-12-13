var questionSelect;
var chatError;
var answerBox;
var interestSelect;
var levelSelect;
var advisorError;
var advisorResult;

var questions = [
    "What is the Saudi Green Initiative?",
    "Tell me about the 10 billion trees target.",
    "How can students practice daily sustainability?",
    "Recommend sustainable destinations in Saudi Arabia.",
    "How can I save water in daily life?",
    "Why is renewable energy important?"
];

var answers = [
    "Under Saudi Vision 2030, the Saudi Green Initiative focuses on emissions reduction, afforestation, clean energy, and wildlife conservation.",
    "The Saudi Green Initiative aims to plant 10 billion trees across Saudi Arabia, rehabilitate degraded land, and protect native ecosystems.",
    "Daily sustainable habits include saving water, turning off unused lights and air conditioning, reducing plastic waste, and recycling.",
    "Key sustainable destinations in Saudi Arabia include Diriyah and AlUla for heritage and eco-tourism, and Abha for mountain nature and conservation.",
    "Turn off the tap while brushing your teeth, fix leaking taps quickly, and use water-efficient appliances. Saving water matters in a dry country like Saudi Arabia.",
    "Renewable energy such as solar and wind reduces emissions and helps Saudi Arabia diversify its energy sources under Vision 2030."
];

function start() {
    questionSelect = document.getElementById( "aiQuestionSelect" );
    chatError = document.getElementById( "aiChatError" );
    answerBox = document.getElementById( "answerBox" );

    interestSelect = document.getElementById( "interestSelect" );
    levelSelect = document.getElementById( "levelSelect" );
    advisorError = document.getElementById( "advisorError" );
    advisorResult = document.getElementById( "advisorResult" );

    document.getElementById( "aiAskBtn" ).addEventListener( "click", sendQuestion, false );
    document.getElementById( "advisorBtn" ).addEventListener( "click", showRecommendation, false );

    document.getElementById( "q1Btn" ).addEventListener( "click", askFirst, false );
    document.getElementById( "q2Btn" ).addEventListener( "click", askSecond, false );
    document.getElementById( "q3Btn" ).addEventListener( "click", askThird, false );
    document.getElementById( "q4Btn" ).addEventListener( "click", askFourth, false );
}

function askFirst() {
    askPreset( "0" );
}

function askSecond() {
    askPreset( "1" );
}

function askThird() {
    askPreset( "2" );
}

function askFourth() {
    askPreset( "3" );
}

function askPreset( number ) {
    questionSelect.value = number;
    sendQuestion();
}

function sendQuestion() {
    var choice = questionSelect.value;
    var number;

    if ( choice == "" ) {
        chatError.innerHTML = "Please choose a question first.";
        return;
    }

    chatError.innerHTML = "";
    number = parseInt( choice );

    answerBox.innerHTML =
        "<div class = 'msg-user'><strong>QUESTION:</strong><br>" +
        questions[ number ] + "</div>" +
        "<div class = 'msg-bot'><strong>GREEN HORIZONS AI:</strong><br>" +
        answers[ number ] + "</div>";
}

function showRecommendation() {
    var interest = interestSelect.value;
    var level = levelSelect.value;
    var destination;
    var actionTip;

    if ( interest == "" || level == "" ) {
        advisorError.innerHTML = "Please select both an interest area and an awareness level.";
        return;
    }

    advisorError.innerHTML = "";

    if ( interest == "culture" ) {
        destination = "Diriyah & AlUla";
        actionTip = "Learn about sustainable heritage architecture and cultural preservation.";
    } else if ( interest == "nature" ) {
        destination = "Abha & AlUla";
        actionTip = "Support native tree planting and nature reserve protection.";
    } else if ( interest == "renewable" ) {
        destination = "NEOM & The Red Sea";
        actionTip = "Follow clean energy updates and reduce unnecessary electricity usage.";
    } else {
        destination = "Riyadh & Jeddah";
        actionTip = "Practice daily water conservation and waste sorting.";
    }

    advisorResult.innerHTML =
        "<strong>Recommended Destination:</strong> " + destination + "<br>" +
        "<strong>Suggested Action:</strong> " + actionTip + "<br>" +
        "<strong>Level (" + level + "):</strong> Keep building consistent eco-friendly habits.";
}

window.addEventListener( "load", start, false );