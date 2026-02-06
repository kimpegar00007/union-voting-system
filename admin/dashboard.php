<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
    header("Location: ../index.php");
    exit();
}

// Get voting statistics grouped by position
$stats = $conn->query("
    SELECT 
        p.id as position_id,
        p.position_name,
        p.description as position_description,
        c.id as candidate_id,
        c.full_name as candidate_name,
        c.photo as candidate_photo,
        COUNT(v.id) as vote_count,
        (SELECT COUNT(*) FROM votes WHERE candidate_id = c.id) as total_votes
    FROM positions p
    LEFT JOIN candidates c ON c.position_id = p.id
    LEFT JOIN votes v ON v.candidate_id = c.id
    GROUP BY p.id, c.id
    ORDER BY p.id, vote_count DESC
");

// Get total voters
$total_voters = $conn->query("SELECT COUNT(*) as total FROM users WHERE is_admin = 0")->fetch_assoc()['total'];

// Get total votes cast
$total_votes = $conn->query("SELECT COUNT(DISTINCT voter_id) as total FROM votes")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Union Voting System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        .stats-card:hover {
            transform: translateY(-5px);
        }
        .progress {
            height: 1rem;
            border-radius: 0.5rem;
            background-color: #e9ecef;
        }
        .progress-bar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .results-accordion .accordion-button {
            background: white;
            box-shadow: none;
            border: none;
            padding: 1.5rem;
        }
        .results-accordion .accordion-button:not(.collapsed) {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .results-accordion .accordion-button:focus {
            box-shadow: none;
        }
        .candidate-card {
            background: white;
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1rem;
            border: 1px solid #e9ecef;
            transition: all 0.3s ease;
        }
        .candidate-card:hover {
            border-color: #667eea;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.1);
        }
        .candidate-photo {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 1rem;
        }
        .winner-badge {
            background: linear-gradient(135deg, #ffd700 0%, #ffa500 100%);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 1rem;
            font-size: 0.8rem;
            margin-left: 1rem;
        }
        .position-stats {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        .position-stat-card {
            flex: 1;
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 10px;
            text-align: center;
        }
        .print-button {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
            transition: all 0.3s ease;
        }
        .print-button:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }
        @media print {
            .no-print {
                display: none !important;
            }
            .accordion-collapse {
                display: block !important;
            }
            .accordion-button::after {
                display: none;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="fas fa-user-shield me-2"></i>Admin Dashboard</a>
            <div class="navbar-nav ms-auto">
                <a href="../auth/logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="stats-card">
                    <h4><i class="fas fa-users me-2"></i>Total Voters</h4>
                    <h2><?php echo $total_voters; ?></h2>
                </div>
            </div>
            <div class="col-md-6">
                <div class="stats-card">
                    <h4><i class="fas fa-vote-yea me-2"></i>Votes Cast</h4>
                    <h2><?php echo $total_votes; ?> (<?php echo round(($total_votes / $total_voters) * 100); ?>%)</h2>
                </div>
            </div>
        </div>

        <div class="accordion results-accordion" id="resultsAccordion">
            <?php
            $current_position = '';
            $position_votes = [];
            $position_data = [];

            // First pass: collect data for each position
            while ($row = $stats->fetch_assoc()) {
                if ($current_position != $row['position_name']) {
                    if ($current_position != '') {
                        $position_data[$current_position]['candidates'] = $position_votes;
                    }
                    $current_position = $row['position_name'];
                    $position_votes = [];
                    $position_data[$current_position] = [
                        'name' => $row['position_name'],
                        'description' => $row['position_description'],
                        'total_votes' => 0
                    ];
                }
                $position_votes[] = $row;
                $position_data[$current_position]['total_votes'] += $row['vote_count'];
            }
            if ($current_position != '') {
                $position_data[$current_position]['candidates'] = $position_votes;
            }

            // Second pass: display the data
            $position_count = 0;
            foreach ($position_data as $position_name => $data): 
                $position_count++;
                $total_position_votes = $data['total_votes'];
                $candidates = $data['candidates'];
                usort($candidates, function($a, $b) {
                    return $b['vote_count'] - $a['vote_count'];
                });
            ?>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button <?php echo $position_count > 1 ? 'collapsed' : ''; ?>" type="button" 
                                data-bs-toggle="collapse" data-bs-target="#position<?php echo $position_count; ?>">
                            <div>
                                <h5 class="mb-0"><?php echo htmlspecialchars($position_name); ?></h5>
                                <small class="text-muted d-block"><?php echo count($candidates); ?> candidates, <?php echo $total_position_votes; ?> total votes</small>
                            </div>
                        </button>
                    </h2>
                    <div id="position<?php echo $position_count; ?>" class="accordion-collapse collapse <?php echo $position_count === 1 ? 'show' : ''; ?>">
                        <div class="accordion-body">
                            <div class="position-stats mb-4">
                                <div class="position-stat-card">
                                    <h6>Total Votes</h6>
                                    <h3><?php echo $total_position_votes; ?></h3>
                                </div>
                                <div class="position-stat-card">
                                    <h6>Voter Turnout</h6>
                                    <h3><?php echo $total_voters > 0 ? round(($total_position_votes / $total_voters) * 100, 1) : 0; ?>%</h3>
                                </div>
                            </div>

                            <?php foreach ($candidates as $index => $candidate): 
                                $percentage = $total_position_votes > 0 ? ($candidate['vote_count'] / $total_position_votes) * 100 : 0;
                            ?>
                                <div class="candidate-card">
                                    <div class="d-flex align-items-center mb-2">
                                        <img src="<?php echo $candidate['candidate_photo'] ? htmlspecialchars($candidate['candidate_photo']) : '../assets/generate_avatar.php'; ?>" 
                                             class="candidate-photo" alt="<?php echo htmlspecialchars($candidate['candidate_name']); ?>">
                                        <div>
                                            <h6 class="mb-0">
                                                <?php echo htmlspecialchars($candidate['candidate_name']); ?>
                                                <?php if ($index === 0 && $candidate['vote_count'] > 0): ?>
                                                    <span class="winner-badge"><i class="fas fa-crown me-1"></i>Leading</span>
                                                <?php endif; ?>
                                            </h6>
                                            <small class="text-muted"><?php echo $candidate['vote_count']; ?> votes</small>
                                        </div>
                                        <div class="ms-auto">
                                            <h5 class="mb-0"><?php echo round($percentage, 1); ?>%</h5>
                                        </div>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar" role="progressbar" 
                                             style="width: <?php echo $percentage; ?>%" 
                                             aria-valuenow="<?php echo $percentage; ?>" 
                                             aria-valuemin="0" 
                                             aria-valuemax="100"></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Print Button -->
        <button onclick="window.print()" class="print-button no-print">
            <i class="fas fa-print fa-lg"></i>
        </button>

        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-plus me-2"></i>Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="manage_positions.php" class="btn btn-outline-primary">
                                <i class="fas fa-sitemap me-2"></i>Manage Positions
                            </a>
                            <a href="manage_candidates.php" class="btn btn-outline-primary">
                                <i class="fas fa-user-tie me-2"></i>Manage Candidates
                            </a>
                            <a href="manage_voters.php" class="btn btn-outline-primary">
                                <i class="fas fa-users me-2"></i>Manage Voters
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-cog me-2"></i>System Settings</h5>
                    </div>
                    <div class="card-body">
                        <form action="update_settings.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Voting Status</label>
                                <select class="form-select" name="voting_status">
                                    <option value="open">Open</option>
                                    <option value="closed">Closed</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Save Settings
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
