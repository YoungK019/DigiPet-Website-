<!DOCTYPE html>
<html lang = "en">
<head>
<title>Home Field</title>

<style> 
/* Internal CSS */
body {
	background-color: plum;
	margin: 0;
	font-family: Georgia, serif;
	}
h1 {
	text-align: center;
	}
#canvases {
	position: relative;
	height: 450px;
	width: 100%;
	}
#canvases canvas {
	position: absolute;
	top: 0;
	left: 0;
}
#field {
	z-index: 1;
}
#pet {
	z-index: 2;
}
.navButton {
	background-color: lavenderblush;
	border-radius: 10px;
	padding: 15px;
	box-shadow: 5px 5px;
}
.navButton:hover {
	color: mediumorchid;
}
h3 {
	text-align: left;
	padding: 10px;
	background-color: mediumorchid;
	color: purple;
}
.foods {
	padding: 10px;
	border-radius: 5px;
	background-color: lavenderblush;
}
.foods:hover {
	color: mediumorchid;
}
</style>

</head>
<body>

<h1>Home Field</h1>

<div> 				<! --Navigation buttons to other pages -->
<a href="journal.php" class="navButton">Journal</a> 
<a href="dino.php" class="navButton">Games</a>	   
</div>

<div>					<! -- set up status for pet -->
<h3 id="affection">Affection: 	0</h3>
<h3 id="hunger">Hunger: 	50</h3>
</div>

<div id="canvases">					<! -- field and pet canvas -->
<canvas id="field" height="450"></canvas>
<canvas id="pet" width="150" height="150"></canvas>
</div>

<div>				<! -- food buttons -->
<button type="button" class="foods" id="cupcake" onclick="updateHunger(10, 30)">Cupcake</button>
<button type="button" class="foods" id="apple" onclick="updateHunger(20, 0)">Apple</button>
<button type="button" class="foods" id="steak" onclick="updateHunger(50, 20)">Steak</button>

<script> 
//creation of canvases
var scriptField = document.getElementById("field");
var context = scriptField.getContext("2d");
var scriptPet = document.getElementById("pet");
var contextPet = scriptPet.getContext("2d");

scriptField.width = window.innerWidth;
context.fillStyle = "PaleGreen";
context.fillRect(0, 0, scriptField.width, 450);
scriptPet.width = scriptField.width;
scriptPet.height = scriptField.height;

const baseX = scriptPet.width /2;
const baseY = scriptPet.height /2;
const baseRadius = 100;
let bounceHeight = 0;
let bounceVelocity = 0;
let particles = [];
let blinkTimer = 0;
let isBlinking = false;

// Google Ai used to assist the creation of pet animations with code suggestions, tested and tweaked before submittion

function happyReaction(symbol = "❤️", count = 5) {
	bounceVelocity = -8;
	for (let i = 0; i < count; i++) {
      particles.push({
        x: baseX + (Math.random() * 80 - 40),
        y: baseY - 60,
        vy: -1 - Math.random() * 1.5,
        alpha: 1,
        text: symbol
      });
	}
}

// affection/hunger funcion
let currentAffection = 0;
const affectionLabel = document.getElementById("affection");
scriptPet.addEventListener('click', (event) => {
      const rect = scriptPet.getBoundingClientRect();
      const clickX = event.clientX - rect.left;
      const clickY = event.clientY - rect.top;
      const distance = Math.hypot(clickX - baseX, clickY - baseY);
      if (distance <= 100 && currentAffection < 100) {
        currentAffection = Math.min(100, currentAffection + 10);
        affectionLabel.textContent = `Affection: ${currentAffection}`;
		happyReaction("❤️", 5);
		}
    });
const affectionInterval = setInterval(() => {
	if (currentAffection > 0) {
		currentAffection -= 10;
	affectionLabel.textContent = `Affection:	${currentAffection}`;
	}
}, 20000);

var hungerAmount = 50;
const hungerLabel = document.getElementById("hunger");
const hungerInterval = setInterval(() => {
	if (hungerAmount > 0) {
		hungerAmount -= 10;
	hungerLabel.textContent = `Hunger:	${hungerAmount}`;
	}
}, 20000);
function updateHunger(foodValue, affectionValue) {
	if (hungerAmount < 100) {
	hungerAmount = Math.min(100, hungerAmount + foodValue);
	currentAffection = Math.min(100, currentAffection + affectionValue);
	hungerLabel.textContent = `Hunger:	${hungerAmount}`;
	affectionLabel.textContent = `Affection: ${currentAffection}`;
	happyReaction("✨", 5);
	} else { 
	alert("The pet is too full to eat more!");
	}
}
// funtion called to draw pet on screen
function drawPet() {
	const x = baseX;
	const y = baseY + bounceHeight;
	
	// ears
	contextPet.fillStyle = "#4a7c7e"; 
	contextPet.beginPath();
	contextPet.ellipse(x - 65, y - 75, 25, 50, -0.4, 0, Math.PI * 2);
	contextPet.fill();
	contextPet.beginPath();
	contextPet.ellipse(x + 65, y - 75, 25, 50, 0.4, 0, Math.PI * 2);
	contextPet.fill();
	
	//body
	contextPet.beginPath();
	contextPet.arc(x, y, baseRadius, 0, Math.PI * 2);
	contextPet.fillStyle = "cadetblue";
	contextPet.fill();	
	
	// cheeks
	contextPet.fillStyle = "lightpink";
	contextPet.beginPath();
	contextPet.ellipse(x - 50, y + 20, 16, 10, 0, 0, Math.PI * 2);
	contextPet.ellipse(x + 50, y + 20, 16, 10, 0, 0, Math.PI * 2);
	contextPet.fill();
	
	//blinking function
	blinkTimer++;
	if (blinkTimer > 180) {
		isBlinking = true;
    if (blinkTimer > 190) {
		isBlinking = false;
		blinkTimer = 0;
    }
  }
	contextPet.fillStyle = "darkslategrey";
	contextPet.strokeStyle = "darkslategrey";
	contextPet.lineWidth = 4;
	
	if (isBlinking) { //closed eyes
	contextPet.beginPath();
    contextPet.moveTo(x - 45, y - 15);
    contextPet.lineTo(x - 25, y - 15);
    contextPet.moveTo(x + 25, y - 15);
    contextPet.lineTo(x + 45, y - 15);
    contextPet.stroke();
	} else { //open eyes
	contextPet.beginPath();
    contextPet.arc(x - 35, y - 15, 20, 0, Math.PI * 2);
    contextPet.arc(x + 35, y - 15, 20, 0, Math.PI * 2);
    contextPet.fill();

    contextPet.fillStyle = "white";
    contextPet.beginPath();
    contextPet.arc(x - 38, y - 18, 10, 0, Math.PI * 2);
    contextPet.arc(x + 32, y - 18, 10, 0, Math.PI * 2);
    contextPet.fill();
	}
	
	contextPet.beginPath(); // mouth expressions
	if (bounceHeight < -2) { //happy jump
		contextPet.arc(x, y + 40, 15, 0, Math.PI);
		contextPet.fillStyle = "#d9534f";
		contextPet.fill();
		contextPet.stroke();
	} else if (hungerAmount <= 20 || currentAffection <= 20) { //frown from hunger/low affection
		contextPet.arc(x, y + 60, 15, Math.PI * 1.15, Math.PI * 1.85);
		contextPet.stroke();
	} else if (currentAffection >= 60) { //smile
		contextPet.arc(x, y + 40, 18, 0.1 * Math.PI, 0.9 * Math.PI);
		contextPet.stroke();
	} else { //neutral
		contextPet.arc(x - 8, y + 40, 8, 0, Math.PI);
		contextPet.stroke();
		contextPet.beginPath();
		contextPet.arc(x + 8, y + 40, 8, 0, Math.PI);
		contextPet.stroke();
  }
}
//animates the pet
function animate() {
	contextPet.clearRect(0, 0, scriptPet.width, scriptPet.height);
	bounceHeight += bounceVelocity;
      if (bounceHeight < 0) {
        bounceVelocity += 0.5; 
      } else {
        bounceHeight = 0;
        bounceVelocity = 0;
      }
	  
	  drawPet();
	  
	  for (let i = particles.length - 1; i >= 0; i--) {
        let p = particles[i];
        p.y += p.vy;
        p.alpha -= 0.02;
        contextPet.globalAlpha = Math.max(0, p.alpha);
        contextPet.fillText(p.text, p.x, p.y);
        if (p.alpha <= 0) particles.splice(i, 1);
      }
      contextPet.globalAlpha = 1;

      requestAnimationFrame(animate);
    }

    animate();
</script>
</div>

</body>
</html>