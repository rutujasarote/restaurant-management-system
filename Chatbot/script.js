function sendMessage() {
  const userInput = document.getElementById("user-input");
  const chatBox = document.getElementById("chat-box");
  const message = userInput.value.trim();
  if (message === "") return;

  // Add user message
  const userMsg = document.createElement("div");
  userMsg.className = "message user";
  userMsg.innerText = message;
  chatBox.appendChild(userMsg);

  // Clear input
  userInput.value = "";

  // Simulate bot reply (you'll replace this with an actual API call)
  setTimeout(() => {
    const botMsg = document.createElement("div");
    botMsg.className = "message bot";
    botMsg.innerText = getBotReply(message);
    chatBox.appendChild(botMsg);
    chatBox.scrollTop = chatBox.scrollHeight;
  }, 500);
}

function getBotReply(msg) {
  msg = msg.toLowerCase();

  if (msg.includes("hello") || msg.includes("hi")) return "Hello! Welcome to our restaurant. How can I assist you?";
  
  if (msg.includes("your name")) return "I'm your restaurant assistant bot!";
  
  if (msg.includes("menu")) return "You can view our full menu here:🍽️";
  
  if (msg.includes("timing") || msg.includes("open") || msg.includes("opening hours"))
    return "We are open every day from 10 AM to 11 PM.";

  if (msg.includes("book") || msg.includes("reservation"))
    return "Sure! You can book a table by calling us at 9876543210 or visiting our reservation page.";

  if (msg.includes("location") || msg.includes("where are you"))
    return "We are located at 123 Food Street, Flavor Town 🍜.";

  if (msg.includes("contact") || msg.includes("phone") || msg.includes("number"))
    return "You can contact us at +91-9876543210.";

  if (msg.includes("delivery"))
    return "Yes, we do offer home delivery through Swiggy and Zomato 🚚.";

  if (msg.includes("thank")) return "You're welcome! 😊";

  if (msg.includes("bye")) return "Thank you for visiting us. Have a tasty day! 👋";

 if (msg.includes("do you have vegan options") || msg.includes("vegan food"))
  return "Yes, we have a variety of vegan dishes. Please check our menu for details.";

if (msg.includes("do you serve alcohol") || msg.includes("alcohol available"))
  return "Yes, we do serve alcoholic beverages. Kindly refer to our drinks menu.";

if (msg.includes("do you offer buffet"))
  return "Yes, we offer a buffet every Sunday from 12 PM to 4 PM.";

if (msg.includes("can i bring my pet") || msg.includes("pet friendly"))
  return "Yes, we are a pet-friendly restaurant!";

if (msg.includes("do you have parking"))
  return "Yes, we offer free parking for our customers.";

if (msg.includes("are kids allowed") || msg.includes("child friendly"))
  return "Absolutely! We have a kid-friendly environment and a special menu for kids.";

if (msg.includes("can i pay online") || msg.includes("online payment"))
  return "Yes, we accept online payments including UPI, net banking, and cards.";

if (msg.includes("do you take group bookings") || msg.includes("group reservation"))
  return "Yes, we do! For groups over 10 people, please call ahead for arrangements.";

if (msg.includes("do you host parties") || msg.includes("party hall"))
  return "Yes, we have a party hall available for birthdays and events.";

if (msg.includes("do you have wheelchair access") || msg.includes("accessible"))
  return "Yes, our restaurant is fully wheelchair accessible.";

if (msg.includes("can i pre-order"))
  return "Yes, you can pre-order meals by calling us at 9876543210.";

if (msg.includes("specials today") || msg.includes("today's special"))
  return "Today's specials include Paneer Tikka Masala and Mango Lassi!";

if (msg.includes("do you have outdoor seating"))
  return "Yes, we offer outdoor seating with a great ambiance.";

if (msg.includes("can i cancel my reservation"))
  return "Yes, please call us directly to cancel your reservation.";

if (msg.includes("do you have live music"))
  return "Yes, we host live music every Friday and Saturday evening.";

if (msg.includes("do you have wifi"))
  return "Yes, we offer free Wi-Fi to all our guests.";

if (msg.includes("do you have happy hour"))
  return "Yes, happy hour is from 5 PM to 7 PM every weekday!";

if (msg.includes("do you serve breakfast"))
  return "Yes, breakfast is served from 8 AM to 11 AM daily.";

if (msg.includes("is your food halal"))
  return "Yes, all our meat is halal certified.";

if (msg.includes("do you accept cards"))
  return "Yes, we accept all major debit and credit cards.";

if (msg.includes("do you have gluten free options"))
  return "Yes, we offer gluten-free items. Ask our staff or check the menu.";

if (msg.includes("do you cater events"))
  return "Yes, we offer catering services for all types of events.";

if (msg.includes("can i change my order"))
  return "Please call us as soon as possible to modify your order.";

if (msg.includes("how long is the wait time"))
  return "Usually 10-15 minutes, but it may vary during peak hours.";

if (msg.includes("do you have loyalty program"))
  return "Yes! Ask our staff to sign up for our rewards program.";

if (msg.includes("do you offer student discount"))
  return "Yes, we offer a 10% discount with valid student ID.";

if (msg.includes("do you offer senior citizen discount"))
  return "Yes, a 15% discount is available for senior citizens.";

if (msg.includes("do you have private dining"))
  return "Yes, we have private dining spaces available for booking.";

if (msg.includes("can i host a meeting there"))
  return "Yes, we have meeting-friendly zones with power outlets and Wi-Fi.";

if (msg.includes("do you have cake for birthdays"))
  return "Yes, we offer birthday cakes! You can pre-order or choose from available options.";

if (msg.includes("Can you recommend something popular on your menu?"))
  return "Absolutely! Our most popular dishes are Butter Chicken, Veg Biryani, and Choco Lava Cake. You should definitely give them a try! 🍛🍰";




}

