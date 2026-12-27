function callCustomer(phone, customerName) {
    alert("Calling " + customerName + " at " + phone);
    window.location.href = "tel:" + phone;
}

function getDirections(address) {
    var url = "https://www.google.com/maps/dir/?api=1&destination=" + encodeURIComponent(address);
    window.open(url, "_blank");
}

function onlyNumber(currentBox, nextBoxId) {
    var val = currentBox.value;
    if (val < "0" || val > "9" || val.length > 1) {
        currentBox.value = val.replace(/[^0-9]/g, "").slice(0, 1);
    }
    if (currentBox.value.length === 1 && nextBoxId !== "") {
        document.getElementById(nextBoxId).focus();
    }
}

function validateOtpForm() {
    var d1 = document.getElementById("d1").value;
    var d2 = document.getElementById("d2").value;
    var d3 = document.getElementById("d3").value;
    var d4 = document.getElementById("d4").value;
    var otp = d1 + d2 + d3 + d4;
    if (otp.length !== 4) {
        alert("Please enter all 4 digits of the OTP.");
        return false;
    }
    for (var i = 0; i < otp.length; i++) {
        if (otp[i] < "0" || otp[i] > "9") {
            alert("OTP must contain numbers only.");
            return false;
        }
    }
    return true;
}

// AJAX + JSON: get updated delivery counts without reloading the page.
function refreshQueueSummary() {
    fetch("index.php?action=queueSummary")
        .then(function (response) {
            if (!response.ok) {
                throw new Error("Could not load queue information.");
            }
            return response.json();
        })
        .then(function (data) {
            document.getElementById("totalAssigned").textContent = data.total;
            document.getElementById("queueSummaryText").textContent = data.shipping + " shipping · " + data.delivered + " delivered";
        })
        .catch(function (error) {
            alert(error.message);
        });
}
