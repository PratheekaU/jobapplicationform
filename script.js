document.getElementById("jobForm").addEventListener("submit", function(e) {
    e.preventDefault(); // stop normal submit

    // Fill preview
    document.getElementById("pvName").textContent = document.getElementById("fullname").value;
    document.getElementById("pvEmail").textContent = document.getElementById("email").value;
    document.getElementById("pvMobile").textContent = document.getElementById("mobile").value;
    document.getElementById("pvQualification").textContent = document.getElementById("qualification").value;
    document.getElementById("pvExperience").textContent = document.getElementById("experience").value + " years";
    document.getElementById("pvSkills").textContent = document.getElementById("skills").value;
    document.getElementById("pvPosition").textContent = document.getElementById("position").value;

    let resumeInput = document.getElementById("resume");
    document.getElementById("pvResume").textContent = resumeInput.files.length > 0 
        ? resumeInput.files[0].name 
        : "Not Uploaded";

    // Show preview modal
    document.getElementById("previewModal").style.display = "flex";
});

// Close preview
document.getElementById("closeBtn").onclick = function() {
    document.getElementById("previewModal").style.display = "none";
};

// Confirm & submit
document.getElementById("confirmBtn").onclick = function() {
    document.getElementById("jobForm").submit();
};