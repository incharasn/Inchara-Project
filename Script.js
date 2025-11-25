document.getElementById("donationForm").addEventListener("submit", function(event){
event.preventDefault();
let name = document.querySelector("input[placeholder='Your Name']").value;
let phone = document.querySelector("input[placeholder='Phone Number']").value;
let item = document.querySelector("input[placeholder='Item to Donate']").value;
let address = document.querySelector("textarea").value;
let list = document.getElementById("donationList");
list.innerHTML += `
<p><b>${name}</b> wants to donate <b>${item}</b>. Contact: ${phone}</p>
`;
alert(" Donation Submitted! We will collect it soon.");
document.getElementById("donationForm").reset();
});