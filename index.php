<?php
session_start();
require_once 'includes/db.php';

// Generate a player ID if not exists
if (!isset($_SESSION['player_id'])) {
    $_SESSION['player_id'] = bin2hex(random_bytes(8));
}

$player_id = $_SESSION['player_id'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GrandMaster Chess | Play Multiplayer Online</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <meta name="description"
        content="A premium multiplayer chess game built with PHP, JS, and CSS. Play with friends in real-time.">
</head>

<body>
    <header>
        <div class="logo">GrandMaster</div>
        <div class="user-info">
            <span style="color: var(--text-muted)">Guest:</span>
            <span style="font-weight: 600">ID_
                <?php echo substr($player_id, 0, 6); ?>
            </span>
        </div>
    </header>

    <main>
        <section class="hero">
            <h1>Master the Art of <br><span style="color: var(--primary)">Strategic Warfare</span></h1>
            <p>Experience chess like never before with our premium multiplayer platform. Real-time matches, sleek
                design, and tactical precision.</p>

            <div class="lobby-controls">
                <button id="createGameBtn" class="btn btn-primary">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 5v14M5 12h14"></path>
                    </svg>
                    Create New Room
                </button>
                <div style="display: flex; gap: 0.5rem;">
                    <input type="text" id="gameIdInput" placeholder="Enter Room ID" class="glass-panel"
                        style="padding: 0 1rem; border-radius: 12px; color: white; border: 1px solid var(--glass); background: rgba(255,255,255,0.05);">
                    <button id="joinGameBtn" class="btn btn-outline">Join Match</button>
                </div>
            </div>
        </section>
    </main>

    <div class="modal-overlay" id="loadingModal">
        <div class="modal glass-panel">
            <h2 id="modalTitle">Creating Room...</h2>
            <p id="modalMsg" style="color: var(--text-muted); margin: 1rem 0 2rem;">Please wait while we set up your
                battlefield.</p>
            <div class="loader-ring"></div>
        </div>
    </div>

    <script>
        document.getElementById('createGameBtn').addEventListener('click', async () => {
            showModal('Creating Room...', 'Setting up a new session...');
            try {
                const response = await fetch('api/create_game.php', { method: 'POST' });
                const data = await response.json();
                if (data.success) {
                    window.location.href = 'game.php?id=' + data.game_id;
                } else {
                    alert('Error: ' + data.message);
                    hideModal();
                }
            } catch (error) {
                console.error(error);
                hideModal();
            }
        });

        document.getElementById('joinGameBtn').addEventListener('click', () => {
            const gameId = document.getElementById('gameIdInput').value.trim();
            if (gameId) {
                window.location.href = 'game.php?id=' + gameId;
            } else {
                alert('Please enter a valid Room ID');
            }
        });

        function showModal(title, msg) {
            document.getElementById('modalTitle').textContent = title;
            document.getElementById('modalMsg').textContent = msg;
            document.getElementById('loadingModal').style.display = 'flex';
        }

        function hideModal() {
            document.getElementById('loadingModal').style.display = 'none';
        }
    </script>

    <style>
        .loader-ring {
            display: inline-block;
            width: 40px;
            height: 40px;
            border: 3px solid rgba(251, 191, 36, 0.3);
            border-radius: 50%;
            border-top-color: var(--primary);
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
    </style>
</body>

</html>