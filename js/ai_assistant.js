// AI Eco-Assistant and Smart Recommendation script

var chatForm;
var questionInput;
var chatError;
var chatArea;
var advisorForm;
var interestSelect;
var levelSelect;
var advisorError;
var advisorResult;

function start() {
    var q1Btn;
    var q2Btn;
    var q3Btn;
    var q4Btn;

    chatForm = document.getElementById("aiChatForm");
    questionInput = document.getElementById("aiQuestionInput");
    chatError = document.getElementById("aiChatError");
    chatArea = document.getElementById("chatArea");

    advisorForm = document.getElementById("aiAdvisorForm");
    interestSelect = document.getElementById("interestSelect");
    levelSelect = document.getElementById("levelSelect");
    advisorError = document.getElementById("advisorError");
    advisorResult = document.getElementById("advisorResult");

    q1Btn = document.getElementById("q1Btn");
    q2Btn = document.getElementById("q2Btn");
    q3Btn = document.getElementById("q3Btn");
    q4Btn = document.getElementById("q4Btn");

    if (chatForm) {
        chatForm.addEventListener("submit", sendQuestion, false);
    }

    if (advisorForm) {
        advisorForm.addEventListener("submit", showRecommendation, false);
    }

    if (q1Btn) {
        q1Btn.addEventListener("click", function () {
            askPreset("What is the Saudi Green Initiative?");
        }, false);
    }

    if (q2Btn) {
        q2Btn.addEventListener("click", function () {
            askPreset("Tell me about the 10 billion trees target.");
        }, false);
    }

    if (q3Btn) {
        q3Btn.addEventListener("click", function () {
            askPreset("How can students practice daily sustainability?");
        }, false);
    }

    if (q4Btn) {
        q4Btn.addEventListener("click", function () {
            askPreset("Recommend sustainable destinations in Saudi Arabia.");
        }, false);
    }
}

function askPreset(sampleText) {
    if (questionInput) {
        questionInput.value = sampleText;
    }
    sendQuestion(null);
}

function getBotReply(userText) {
    var text = userText.toLowerCase();

    if (text.indexOf("tree") != -1 || text.indexOf("10 billion") != -1 || text.indexOf("plant") != -1) {
        return "The Saudi Green Initiative aims to plant 10 billion trees across Saudi Arabia, rehabilitate degraded land, and protect native ecosystems.";
    } else if (text.indexOf("vision 2030") != -1 || text.indexOf("green initiative") != -1 || text.indexOf("sgi") != -1) {
        return "Under Saudi Vision 2030, the Saudi Green Initiative focuses on emissions reduction, afforestation, clean energy, and wildlife conservation.";
    } else if (text.indexOf("habit") != -1 || text.indexOf("water") != -1 || text.indexOf("energy") != -1 || text.indexOf("recycle") != -1) {
        return "Daily sustainable habits include saving water, turning off unused lights and air conditioning, reducing plastic waste, and recycling.";
    } else if (text.indexOf("destination") != -1 || text.indexOf("alula") != -1 || text.indexOf("diriyah") != -1 || text.indexOf("abha") != -1) {
        return "Key sustainable destinations in Saudi Arabia include Diriyah and AlUla for heritage and eco-tourism, and Abha for mountain nature and conservation.";
    } else {
        return "Green Horizons promotes Saudi Vision 2030 sustainability goals. Try asking about 10 billion trees, daily eco habits, or eco destinations.";
    }
}

function sendQuestion(event) {
    var text;
    var reply;

    if (event && event.preventDefault) {
        event.preventDefault();
    }

    if (!questionInput || !chatError || !chatArea) {
        return false;
    }

    text = questionInput.value.trim();

    if (text == "") {
        chatError.innerHTML = "Please enter a question first.";
        return false;
    } else if (text.length < 3) {
        chatError.innerHTML = "Please type at least 3 characters.";
        return false;
    } else {
        chatError.innerHTML = "";
        chatArea.innerHTML += "<div class = 'msg-user'><strong>YOU:</strong><br>" + text + "</div>";
        reply = getBotReply(text);
        chatArea.innerHTML += "<div class = 'msg-bot'><strong>GREEN HORIZONS AI:</strong><br>" + reply + "</div>";
        chatArea.scrollTop = chatArea.scrollHeight;
        questionInput.value = "";
        return true;
    }
}

function showRecommendation(event) {
    var interest;
    var level;
    var destination;
    var actionTip;

    if (event && event.preventDefault) {
        event.preventDefault();
    }

    if (!interestSelect || !levelSelect || !advisorError || !advisorResult) {
        return false;
    }

    interest = interestSelect.value;
    level = levelSelect.value;

    if (interest == "" || level == "") {
        advisorError.innerHTML = "Please select both an interest area and an awareness level.";
        return false;
    }

    advisorError.innerHTML = "";

    if (interest == "culture") {
        destination = "Diriyah & AlUla";
        actionTip = "Learn about sustainable heritage architecture and cultural preservation.";
    } else if (interest == "nature") {
        destination = "Abha & AlUla";
        actionTip = "Support native tree planting and nature reserve protection.";
    } else if (interest == "renewable") {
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

    return true;
}

window.addEventListener("load", start, false);