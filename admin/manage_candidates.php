<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
    header("Location: ../index.php");
    exit();
}

// Handle candidate operations
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $photo = '';
                if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
                    $target_dir = "../uploads/candidates/";
                    if (!file_exists($target_dir)) {
                        mkdir($target_dir, 0777, true);
                    }
                    $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
                    $photo = $target_dir . uniqid() . '.' . $ext;
                    move_uploaded_file($_FILES['photo']['tmp_name'], $photo);
                }
                
                $stmt = $conn->prepare("INSERT INTO candidates (position_id, full_name, photo, platform) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("isss", $_POST['position_id'], $_POST['full_name'], $photo, $_POST['platform']);
                $stmt->execute();
                break;
                
            case 'edit':
                $photo = $_POST['current_photo'];
                if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
                    if ($photo && file_exists($photo)) {
                        unlink($photo);
                    }
                    $target_dir = "../uploads/candidates/";
                    $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
                    $photo = $target_dir . uniqid() . '.' . $ext;
                    move_uploaded_file($_FILES['photo']['tmp_name'], $photo);
                }
                
                $stmt = $conn->prepare("UPDATE candidates SET position_id = ?, full_name = ?, photo = ?, platform = ? WHERE id = ?");
                $stmt->bind_param("isssi", $_POST['position_id'], $_POST['full_name'], $photo, $_POST['platform'], $_POST['candidate_id']);
                $stmt->execute();
                break;
                
            case 'delete':
                $stmt = $conn->prepare("SELECT photo FROM candidates WHERE id = ?");
                $stmt->bind_param("i", $_POST['candidate_id']);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($photo = $result->fetch_assoc()['photo']) {
                    if (file_exists($photo)) {
                        unlink($photo);
                    }
                }
                
                $stmt = $conn->prepare("DELETE FROM candidates WHERE id = ?");
                $stmt->bind_param("i", $_POST['candidate_id']);
                $stmt->execute();
                break;
        }
        header("Location: manage_candidates.php?success=1");
        exit();
    }
}

// Get all positions for the dropdown
$positions = $conn->query("SELECT * FROM positions ORDER BY position_name");

// Get all candidates with their position names
$candidates = $conn->query("
    SELECT c.*, p.position_name 
    FROM candidates c 
    JOIN positions p ON c.position_id = p.id 
    ORDER BY p.position_name, c.full_name
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Candidates - Union Voting System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .navbar { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .card { border-radius: 15px; box-shadow: 0 0 15px rgba(0,0,0,0.1); }
        .btn-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
        }
        .btn-gradient:hover { 
            color: white;
            opacity: 0.9;
        }
        .candidate-photo {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 50%;
        }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-user-shield me-2"></i>Admin Dashboard
            </a>
            <div class="navbar-nav ms-auto">
                <a href="dashboard.php" class="nav-link">
                    <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                </a>
                <a href="../auth/logout.php" class="nav-link">
                    <i class="fas fa-sign-out-alt me-1"></i>Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i>Add New Candidate</h5>
                    </div>
                    <div class="card-body">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="action" value="add">
                            <div class="mb-3">
                                <label class="form-label">Position</label>
                                <select class="form-select" name="position_id" required>
                                    <option value="">Select Position</option>
                                    <?php while ($position = $positions->fetch_assoc()): ?>
                                        <option value="<?php echo $position['id']; ?>">
                                            <?php echo htmlspecialchars($position['position_name']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control" name="full_name" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Photo</label>
                                <input type="file" class="form-control" name="photo" accept="image/*">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Platform</label>
                                <textarea class="form-control" name="platform" rows="3"></textarea>
                            </div>
                            <button type="submit" class="btn btn-gradient w-100">
                                <i class="fas fa-plus-circle me-2"></i>Add Candidate
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-list me-2"></i>Existing Candidates</h5>
                    </div>
                    <div class="card-body">
                        <?php if (isset($_GET['success'])): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                Operation completed successfully!
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Photo</th>
                                        <th>Name</th>
                                        <th>Position</th>
                                        <th>Platform</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($candidate = $candidates->fetch_assoc()): ?>
                                        <tr>
                                            <td>
                                                <img src="<?php echo $candidate['photo'] ? htmlspecialchars($candidate['photo']) : '../assets/default-avatar.png'; ?>" 
                                                     class="candidate-photo" alt="<?php echo htmlspecialchars($candidate['full_name']); ?>">
                                            </td>
                                            <td><?php echo htmlspecialchars($candidate['full_name']); ?></td>
                                            <td><?php echo htmlspecialchars($candidate['position_name']); ?></td>
                                            <td><?php echo htmlspecialchars($candidate['platform']); ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" 
                                                        data-bs-target="#editModal<?php echo $candidate['id']; ?>">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-danger" data-bs-toggle="modal" 
                                                        data-bs-target="#deleteModal<?php echo $candidate['id']; ?>">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>

                                        <!-- Edit Modal -->
                                        <div class="modal fade" id="editModal<?php echo $candidate['id']; ?>">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit Candidate</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form action="" method="POST" enctype="multipart/form-data">
                                                        <div class="modal-body">
                                                            <input type="hidden" name="action" value="edit">
                                                            <input type="hidden" name="candidate_id" value="<?php echo $candidate['id']; ?>">
                                                            <input type="hidden" name="current_photo" value="<?php echo $candidate['photo']; ?>">
                                                            
                                                            <div class="mb-3">
                                                                <label class="form-label">Position</label>
                                                                <select class="form-select" name="position_id" required>
                                                                    <?php 
                                                                    $positions->data_seek(0);
                                                                    while ($position = $positions->fetch_assoc()): 
                                                                    ?>
                                                                        <option value="<?php echo $position['id']; ?>" 
                                                                                <?php echo $position['id'] == $candidate['position_id'] ? 'selected' : ''; ?>>
                                                                            <?php echo htmlspecialchars($position['position_name']); ?>
                                                                        </option>
                                                                    <?php endwhile; ?>
                                                                </select>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Full Name</label>
                                                                <input type="text" class="form-control" name="full_name" 
                                                                       value="<?php echo htmlspecialchars($candidate['full_name']); ?>" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Photo</label>
                                                                <input type="file" class="form-control" name="photo" accept="image/*">
                                                                <?php if ($candidate['photo']): ?>
                                                                    <div class="mt-2">
                                                                        <img src="<?php echo htmlspecialchars($candidate['photo']); ?>" 
                                                                             class="candidate-photo" alt="Current photo">
                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Platform</label>
                                                                <textarea class="form-control" name="platform" rows="3"><?php echo htmlspecialchars($candidate['platform']); ?></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-primary">Save Changes</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Delete Modal -->
                                        <div class="modal fade" id="deleteModal<?php echo $candidate['id']; ?>">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Confirm Delete</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        Are you sure you want to delete the candidate "<?php echo htmlspecialchars($candidate['full_name']); ?>"?
                                                    </div>
                                                    <div class="modal-footer">
                                                        <form action="" method="POST">
                                                            <input type="hidden" name="action" value="delete">
                                                            <input type="hidden" name="candidate_id" value="<?php echo $candidate['id']; ?>">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-danger">Delete</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
