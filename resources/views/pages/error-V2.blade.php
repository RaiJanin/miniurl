<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="{{ asset('icon/error.png') }}">
    <title>404 - Page Not Found</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: white;
            overflow: hidden;
        }

        .container {
            text-align: center;
            z-index: 10;
            position: relative;
        }

        h1 {
            font-size: 10em;
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        p {
            font-size: 1.5em;
            margin: 20px 0;
        }

        .interactive-btn {
            background: rgba(255,255,255,0.2);
            border: 2px solid white;
            color: white;
            padding: 15px 30px;
            font-size: 1.2em;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin: 10px;
        }

        .interactive-btn:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .interactive-btn:active {
            transform: translateY(0);
        }

        #particles {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }

        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: white;
            border-radius: 50%;
            opacity: 0.7;
            animation: float 6s infinite linear;
        }

        @keyframes float {
            0% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 0.7;
            }
            90% {
                opacity: 0.7;
            }
            100% {
                transform: translateY(-100px) rotate(360deg);
                opacity: 0;
            }
        }

        .hidden {
            display: none;
        }
    </style>
</head>
<body>
    <div id="particles"></div>
    <div class="container">
        <h1>404</h1>
        <p>Oops! The page you're looking for has wandered off into the digital wilderness.</p>
        <button class="interactive-btn" onclick="goHome()">Go Home</button>
        <button class="interactive-btn" onclick="playGame()">Play a Mini-Game</button>
        
        <div id="game" class="hidden">
            <h2>Find the Hidden Link!</h2>
            <p>Click on the moving stars to reveal a surprise. (Hint: There are 5!)</p>
            <div id="star-game"></div>
            <p id="score">Stars found: 0/5</p>
            <button class="interactive-btn" onclick="resetGame()">Reset Game</button>
        </div>
    </div>

    <script>
        // Create floating particles
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            for (let i = 0; i < 50; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.animationDelay = Math.random() * 6 + 's';
                particle.style.animationDuration = (Math.random() * 3 + 3) + 's';
                particlesContainer.appendChild(particle);
            }
        }

        function goHome() {
             window.location.href = `{{ url('/m-app') }}`;
        }

        function playGame() {
            document.getElementById('game').classList.remove('hidden');
            initGame();
        }

        // Mini-game: Click moving stars
        let score = 0;
        function initGame() {
            const gameContainer = document.getElementById('star-game');
            gameContainer.innerHTML = '';
            score = 0;
            updateScore();

            for (let i = 0; i < 5; i++) {
                const star = document.createElement('div');
                star.style.position = 'absolute';
                star.style.width = '20px';
                star.style.height = '20px';
                star.style.background = 'yellow';
                star.style.borderRadius = '50%';
                star.style.cursor = 'pointer';
                star.style.left = Math.random() * 80 + 'vw';
                star.style.top = Math.random() * 80 + 'vh';
                star.style.animation = 'float 4s infinite ease-in-out';
                star.onclick = () => {
                    star.style.display = 'none';
                    score++;
                    updateScore();
                    if (score === 5) {
                        alert('Congratulations! You found all the stars. Here\'s your reward: The page exists in your imagination! 🎉');
                    }
                };
                gameContainer.appendChild(star);
            }
        }

        function updateScore() {
            document.getElementById('score').textContent = `Stars found: ${score}/5`;
        }

        function resetGame() {
            document.getElementById('game').innerHTML = `
                <h2>Find the Hidden Link!</h2>
                <p>Click on the moving stars to reveal a surprise. (Hint: There are 5!)</p>
                <div id="star-game"></div>
                <p id="score">Stars found: 0/5</p>
                <button class="interactive-btn" onclick="resetGame()">Reset Game</button>
            `;
            initGame();
        }

        // Initialize particles on load
        createParticles();
    </script>
</body>
</html>
