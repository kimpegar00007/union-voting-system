<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Get all positions
$positions = $conn->query("SELECT * FROM positions ORDER BY id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cast Your Vote - Union Voting System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @media print {
            body * {
                visibility: hidden;
            }
            #printableArea, #printableArea * {
                visibility: visible;
            }
            #printableArea {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
            .modal-footer, .btn-close {
                display: none !important;
            }
        }
        body {
            background-color: #f0f2f5;
            min-height: 100vh;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .position-section {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.6s ease forwards;
            display: none;
        }
        .position-section.active {
            display: block;
        }
        .position-nav-btn {
            background: #f0f2f5;
            border: 2px solid transparent;
            border-radius: 8px;
            padding: 0.5rem 1rem;
            font-weight: 500;
            color: #4a5568;
            transition: all 0.3s ease;
        }
        .position-nav-btn:hover {
            background: #e2e8f0;
            color: #2d3748;
        }
        .position-nav-btn.completed {
            background: #c6f6d5;
            color: #276749;
            border-color: #276749;
        }
        .position-nav-btn.active {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }
        .voting-progress .progress {
            border-radius: 10px;
            background-color: #e2e8f0;
        }
        .voting-progress .progress-bar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
            transition: width 0.3s ease;
        }
        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .candidate-card {
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
            margin-bottom: 20px;
            background: white;
            border: 2px solid transparent;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .candidate-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15);
        }
        .candidate-photo-wrapper {
            position: relative;
            padding-top: 100%;
            overflow: hidden;
            background: linear-gradient(45deg, #f3f4f6, #fff);
        }
        .candidate-photo {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .candidate-card:hover .candidate-photo {
            transform: scale(1.05);
        }
        .candidate-info {
            padding: 1.5rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        .candidate-name {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #2d3748;
        }
        .candidate-platform {
            color: #4a5568;
            flex-grow: 1;
            margin-bottom: 1rem;
        }
        .vote-checkbox {
            position: relative;
            padding: 1rem;
            border-top: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }
        .vote-checkbox input[type='radio'] {
            display: none;
        }
        .vote-checkbox label {
            display: block;
            padding: 0.75rem 1rem;
            background: #f7fafc;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            font-weight: 500;
        }
        .vote-checkbox label:hover {
            background: #edf2f7;
        }
        .vote-checkbox input[type='radio']:checked + label {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .vote-checkbox input[type='radio']:checked + label::before {
            content: '✓';
            margin-right: 0.5rem;
        }
        .candidate-card.selected {
            border-color: #667eea;
            box-shadow: 0 0 0 2px #667eea;
        }
        .position-title {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.2);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="fas fa-vote-yea me-2"></i>Union Voting System</a>
            <div class="navbar-nav ms-auto">
                <span class="nav-item nav-link text-white">Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                <a href="auth/logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success" role="alert">
            <i class="fas fa-check-circle me-2"></i>Your vote has been recorded successfully!
        </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($_GET['error']); ?>
        </div>
        <?php endif; ?>

        <!-- Progress bar -->
        <div class="voting-progress mb-4">
            <div class="progress" style="height: 10px;">
                <div class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
            <div class="d-flex justify-content-between mt-2">
                <small class="text-muted">Progress: <span id="positions-completed">0</span> of <?php echo $positions->num_rows; ?> positions</small>
                <small class="text-muted">Remaining: <span id="positions-remaining"><?php echo $positions->num_rows; ?></span></small>
            </div>
        </div>

        <!-- Voting Instructions -->
        <div class="alert alert-info mb-4" role="alert">
            <h5 class="alert-heading"><i class="fas fa-info-circle me-2"></i>How to Vote</h5>
            <ol class="mb-0">
                <li>Review each position and their candidates carefully</li>
                <li>Click on a candidate's card to select them</li>
                <li>Make sure to vote for all positions</li>
                <li>Review your choices before submitting</li>
            </ol>
        </div>

        <form action="vote.php" method="POST" id="voting-form">
            <!-- Position Navigation -->
            <div class="position-navigation mb-4 d-flex gap-2 flex-wrap">
                <?php 
                $position_count = 0;
                while ($position = $positions->fetch_assoc()):
                    $position_count++;
                ?>
                    <button type="button" class="btn position-nav-btn" data-position="<?php echo $position_count; ?>">
                        <?php echo $position_count; ?>. <?php echo htmlspecialchars($position['position_name']); ?>
                    </button>
                <?php endwhile; 
                $positions->data_seek(0); // Reset positions result pointer
                ?>
            </div>
            <?php while ($position = $positions->fetch_assoc()): ?>
                <div class="position-section mb-5">
                    <div class="position-title">
                        <h3 class="mb-2"><?php echo htmlspecialchars($position['position_name']); ?></h3>
                        <p class="mb-0 text-white-50"><?php echo htmlspecialchars($position['description']); ?></p>
                    </div>

                    <?php
                    $candidates = $conn->query("SELECT * FROM candidates WHERE position_id = " . $position['id']);
                    ?>
                    <div class="row">
                        <?php while ($candidate = $candidates->fetch_assoc()): ?>
                            <div class="col-md-4 mb-4">
                                <div class="candidate-card">
                                    <div class="candidate-photo-wrapper">
                                        <img src="<?php echo $candidate['photo'] ? htmlspecialchars($candidate['photo']) : 'assets/generate_avatar.php'; ?>" 
                                             class="candidate-photo" 
                                             alt="<?php echo htmlspecialchars($candidate['full_name']); ?>" 
                                             onerror="this.src='assets/generate_avatar.php';">
                                    </div>
                                    <div class="candidate-info">
                                        <h3 class="candidate-name"><?php echo htmlspecialchars($candidate['full_name']); ?></h3>
                                        <p class="candidate-platform"><?php echo htmlspecialchars($candidate['platform']); ?></p>
                                    </div>
                                    <div class="vote-checkbox">
                                        <input type="radio" 
                                               id="candidate_<?php echo $candidate['id']; ?>" 
                                               name="vote[<?php echo $position['id']; ?>]" 
                                               value="<?php echo $candidate['id']; ?>" 
                                               required>
                                        <label for="candidate_<?php echo $candidate['id']; ?>">
                                            Select as <?php echo htmlspecialchars($position['position_name']); ?>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            <?php endwhile; ?>

            <div class="d-grid gap-2 col-md-6 mx-auto mb-5">
                <button type="button" id="review-votes" class="btn btn-primary btn-lg" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; padding: 1rem; border-radius: 10px; font-weight: 600; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3); transition: all 0.3s ease;">
                    <i class="fas fa-clipboard-check me-2"></i>Review and Submit Votes
                </button>
            </div>
        </form>
    </div>

    <!-- Voting Summary Modal -->
    <div class="modal fade" id="voteSummaryModal" tabindex="-1" aria-labelledby="voteSummaryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-gradient" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <h5 class="modal-title" id="voteSummaryModalLabel">
                        <i class="fas fa-ballot-check me-2"></i>Your Voting Summary
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="printableArea">
                    <!-- Header for print -->
                    <div class="d-none d-print-block mb-4">
                        <h2 class="text-center">Union Voting System - Ballot Summary</h2>
                        <p class="text-center">Date: <?php echo date('F j, Y'); ?></p>
                        <p class="text-center">Voter: <?php echo htmlspecialchars($_SESSION['full_name']); ?></p>
                        <hr>
                    </div>

                    <div id="voteSummaryContent">
                        <!-- Will be populated by JavaScript -->
                    </div>

                    <!-- Footer for print -->
                    <div class="d-none d-print-block mt-4">
                        <hr>
                        <p class="text-center">This is your official voting record. Please keep for your reference.</p>
                    </div>
                </div>
                <div class="modal-footer d-print-none">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Close
                    </button>
                    <button type="button" class="btn btn-info" onclick="window.print();">
                        <i class="fas fa-print me-2"></i>Print Summary
                    </button>
                    <button type="button" class="btn btn-success" id="confirmVote">
                        <i class="fas fa-check-circle me-2"></i>Confirm and Submit
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const positions = document.querySelectorAll('.position-section');
            const navButtons = document.querySelectorAll('.position-nav-btn');
            const progressBar = document.querySelector('.progress-bar');
            const positionsCompletedEl = document.getElementById('positions-completed');
            const positionsRemainingEl = document.getElementById('positions-remaining');
            const form = document.getElementById('voting-form');
            const totalPositions = positions.length;
            let currentPosition = 0;
            let completedPositions = new Set();

            // Initialize first position
            showPosition(0);
            updateProgress();

            // Navigation button clicks
            navButtons.forEach((btn, index) => {
                btn.addEventListener('click', () => showPosition(index));
            });

            // Handle radio button changes
            document.querySelectorAll('input[type="radio"]').forEach(radio => {
                radio.addEventListener('change', function() {
                    const positionId = this.name.match(/\d+/)[0];
                    const positionIndex = Array.from(positions).findIndex(pos => 
                        pos.querySelector(`input[name="vote[${positionId}]"]`));

                    // Update selected card
                    const cards = positions[positionIndex].querySelectorAll('.candidate-card');
                    cards.forEach(card => card.classList.remove('selected'));
                    this.closest('.candidate-card').classList.add('selected');

                    // Mark position as completed
                    completedPositions.add(positionIndex);
                    navButtons[positionIndex].classList.add('completed');

                    // Auto-advance to next position after short delay
                    setTimeout(() => {
                        if (positionIndex < totalPositions - 1) {
                            showPosition(positionIndex + 1);
                        }
                    }, 500);

                    updateProgress();
                });
            });

            // Add hover effect to candidate photos
            document.querySelectorAll('.candidate-photo').forEach(photo => {
                photo.addEventListener('mouseover', function() {
                    this.style.transform = 'scale(1.05)';
                });
                photo.addEventListener('mouseout', function() {
                    this.style.transform = 'scale(1)';
                });
            });

            // Handle review votes button
            document.getElementById('review-votes').addEventListener('click', function() {
                if (completedPositions.size < totalPositions) {
                    const missingPositions = [];
                    positions.forEach((pos, index) => {
                        if (!completedPositions.has(index)) {
                            missingPositions.push(navButtons[index].textContent.trim());
                        }
                    });
                    alert(`Please complete voting for all positions. Missing votes for:\n${missingPositions.join('\n')}`);
                    return;
                }

                // Generate voting summary
                let summaryHTML = '<div class="list-group">';
                positions.forEach((pos, index) => {
                    const positionName = navButtons[index].textContent.trim().substring(3); // Remove the number prefix
                    const selectedRadio = pos.querySelector('input[type="radio"]:checked');
                    const selectedCard = selectedRadio.closest('.candidate-card');
                    const candidateName = selectedCard.querySelector('.candidate-name').textContent;
                    const candidatePlatform = selectedCard.querySelector('.candidate-platform').textContent;

                    summaryHTML += `
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-1">${positionName}</h5>
                                <span class="badge bg-primary rounded-pill">#${index + 1}</span>
                            </div>
                            <p class="mb-1"><strong>Selected Candidate:</strong> ${candidateName}</p>
                            <small class="text-muted">Platform: ${candidatePlatform}</small>
                        </div>`;
                });
                summaryHTML += '</div>';

                document.getElementById('voteSummaryContent').innerHTML = summaryHTML;
                new bootstrap.Modal(document.getElementById('voteSummaryModal')).show();
            });

            // Handle confirm vote button
            document.getElementById('confirmVote').addEventListener('click', function() {
                form.submit();
            });

            function showPosition(index) {
                if (index < 0 || index >= totalPositions) return;

                positions.forEach((pos, i) => {
                    pos.style.display = i === index ? 'block' : 'none';
                    navButtons[i].classList.toggle('active', i === index);
                });

                currentPosition = index;
                positions[index].style.animationDelay = '0s';
                positions[index].style.opacity = '0';
                setTimeout(() => positions[index].style.opacity = '1', 50);
            }

            function updateProgress() {
                const progress = (completedPositions.size / totalPositions) * 100;
                progressBar.style.width = `${progress}%`;
                progressBar.setAttribute('aria-valuenow', progress);

                positionsCompletedEl.textContent = completedPositions.size;
                positionsRemainingEl.textContent = totalPositions - completedPositions.size;
            }
        });
    </script>
</body>
</html>
