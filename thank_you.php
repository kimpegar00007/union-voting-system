<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Get voting statistics
$totalVotersQuery = $conn->query("SELECT COUNT(*) as count FROM users WHERE is_admin = 0");
$totalVoters = $totalVotersQuery ? $totalVotersQuery->fetch_assoc()['count'] : 0;

$votedUsersQuery = $conn->query("SELECT COUNT(DISTINCT voter_id) as count FROM votes");
$votedUsers = $votedUsersQuery ? $votedUsersQuery->fetch_assoc()['count'] : 0;

$votingPercentage = $totalVoters > 0 ? ($votedUsers / $totalVoters) * 100 : 0;

// Get position with highest participation
$highestParticipationQuery = $conn->query("
    SELECT p.position_name, COUNT(*) as vote_count 
    FROM votes v 
    JOIN candidates c ON v.candidate_id = c.id 
    JOIN positions p ON c.position_id = p.id 
    GROUP BY p.id, p.position_name 
    ORDER BY vote_count DESC 
    LIMIT 1
");
$highestParticipation = $highestParticipationQuery ? $highestParticipationQuery->fetch_assoc() : ['position_name' => 'No votes yet', 'vote_count' => 0];

// Get total votes cast
$totalVotesQuery = $conn->query("SELECT COUNT(*) as count FROM votes");
$totalVotes = $totalVotesQuery ? $totalVotesQuery->fetch_assoc()['count'] : 0;

// Clear session voting data
unset($_SESSION['has_voted']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You for Voting - Union Voting System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f6f8fd 0%, #f0f2f5 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .thank-you-container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 2rem;
        }
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            color: transparent;
        }
        .confetti {
            position: fixed;
            width: 10px;
            height: 10px;
            background-color: #f0f;
            animation: confetti 5s ease-in-out infinite;
        }
        @keyframes confetti {
            0% { transform: translateY(0) rotate(0deg); }
            100% { transform: translateY(100vh) rotate(720deg); }
        }
        .logout-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            color: white;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
            color: white;
        }
    </style>
</head>
<body>
    <div class="thank-you-container">
        <div class="text-center mb-5">
            <i class="fas fa-check-circle stat-icon mb-3" style="font-size: 4rem;"></i>
            <h1 class="display-4 mb-3">Thank You for Voting!</h1>
            <p class="lead text-muted">Your voice matters in shaping our union's future.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="stat-card">
                    <i class="fas fa-users stat-icon"></i>
                    <h3>Voter Participation</h3>
                    <h4><?php echo number_format($votingPercentage, 1); ?>%</h4>
                    <p class="text-muted">
                        <?php if ($totalVoters > 0): ?>
                            <?php echo $votedUsers; ?> out of <?php echo $totalVoters; ?> members have voted
                        <?php else: ?>
                            No registered voters yet
                        <?php endif; ?>
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="stat-card">
                    <i class="fas fa-chart-bar stat-icon"></i>
                    <h3>Total Votes Cast</h3>
                    <h4><?php echo number_format($totalVotes); ?></h4>
                    <p class="text-muted"><?php echo $totalVotes > 0 ? 'Across all positions' : 'No votes cast yet'; ?></p>
                </div>
            </div>
            <div class="col-md-12">
                <div class="stat-card">
                    <i class="fas fa-trophy stat-icon"></i>
                    <h3>Highest Participation</h3>
                    <h4><?php echo htmlspecialchars($highestParticipation['position_name']); ?></h4>
                    <p class="text-muted">
                        <?php if ($highestParticipation['vote_count'] > 0): ?>
                            Most engaged position with <?php echo $highestParticipation['vote_count']; ?> votes
                        <?php else: ?>
                            Waiting for first votes
                        <?php endif; ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <p class="mb-4">You have successfully cast your vote. The results will be announced after the voting period ends.</p>
            <a href="auth/logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt me-2"></i>Logout
            </a>
        </div>
    </div>

    <script>
        // Create confetti effect
        function createConfetti() {
            const colors = ['#667eea', '#764ba2', '#ed64a6', '#48bb78', '#4299e1'];
            for (let i = 0; i < 50; i++) {
                const confetti = document.createElement('div');
                confetti.className = 'confetti';
                confetti.style.left = Math.random() * 100 + 'vw';
                confetti.style.animationDelay = Math.random() * 5 + 's';
                confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                document.body.appendChild(confetti);
            }
        }
        createConfetti();
    </script>
</body>
</html>
