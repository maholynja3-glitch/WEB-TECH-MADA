<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "web_tech_mada");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// Famafana kaomandy
if(isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM commandes WHERE id = $id");
    header("Location: admin.php");
}

$total_cmd = $conn->query("SELECT COUNT(*) as total FROM commandes")->fetch_assoc()['total'];
$sql = "SELECT * FROM commandes ORDER BY daty_nanaovana DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="mg">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Tech Admin | Pro Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Orbitron:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --sidebar-width: 280px;
            --primary: #00d2ff;
            --secondary: #9d50bb;
            --dark-bg: #0b0f1a;
            --glass: rgba(255, 255, 255, 0.03);
            --border: rgba(255, 255, 255, 0.08);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background-color: var(--dark-bg); color: #e2e8f0; display: flex; min-height: 100vh; overflow-x: hidden; }

        /* --- SIDEBAR --- */
        .sidebar {
            width: var(--sidebar-width);
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(10px);
            border-right: 1px solid var(--border);
            position: fixed;
            height: 100vh;
            display: flex;
            flex-direction: column;
            padding: 30px 20px;
            z-index: 100;
        }

        .logo {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.4rem;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 50px;
            text-shadow: 0 0 10px rgba(0, 210, 255, 0.3);
        }

        .menu-label { font-size: 0.7rem; text-transform: uppercase; color: #64748b; letter-spacing: 1px; margin: 20px 0 10px 10px; font-weight: 800; }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 14px 18px;
            color: #94a3b8;
            text-decoration: none;
            border-radius: 12px;
            transition: 0.3s;
            margin-bottom: 5px;
            gap: 15px;
        }

        .nav-link i { font-size: 1.1rem; width: 25px; }
        .nav-link:hover, .nav-link.active { background: var(--glass); color: var(--primary); border: 1px solid var(--border); }
        .nav-link.active { background: linear-gradient(90deg, rgba(0,210,255,0.1), transparent); border-left: 3px solid var(--primary); }

        .logout-btn { margin-top: auto; color: #f87171; border: 1px solid rgba(248, 113, 113, 0.2); }
        .logout-btn:hover { background: rgba(248, 113, 113, 0.1); color: #ff7e7e; }

        /* --- MAIN CONTENT --- */
        .main-container {
            margin-left: var(--sidebar-width);
            flex: 1;
            padding: 40px;
        }

        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; }
        .user-profile { display: flex; align-items: center; gap: 15px; background: var(--glass); padding: 8px 20px; border-radius: 50px; border: 1px solid var(--border); }

        /* Stats Cards */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; margin-bottom: 40px; }
        .stat-card { background: var(--glass); padding: 25px; border-radius: 20px; border: 1px solid var(--border); position: relative; overflow: hidden; }
        .stat-card::after { content: ''; position: absolute; top: 0; left: 0; width: 4px; height: 100%; background: var(--primary); }
        .stat-card h3 { font-size: 0.85rem; color: #94a3b8; margin-bottom: 10px; }
        .stat-card .val { font-size: 2.2rem; font-weight: 800; font-family: 'Inter'; }

        /* Table Style */
        .card-table { background: var(--glass); border-radius: 24px; border: 1px solid var(--border); padding: 30px; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 800px; }
        th { text-align: left; padding: 15px; color: #64748b; font-size: 0.75rem; text-transform: uppercase; border-bottom: 1px solid var(--border); }
        td { padding: 20px 15px; border-bottom: 1px solid rgba(255,255,255,0.02); }

        .client-info { display: flex; flex-direction: column; gap: 4px; }
        .client-name { font-weight: 600; color: #fff; }
        .client-phone { font-size: 0.8rem; color: var(--primary); }

        .badge-tolotra { padding: 6px 12px; border-radius: 8px; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; }
        .Premium { background: rgba(157, 80, 187, 0.15); color: #d8b4fe; border: 1px solid rgba(157, 80, 187, 0.3); }
        .Normal { background: rgba(58, 123, 213, 0.15); color: #7dd3fc; border: 1px solid rgba(58, 123, 213, 0.3); }
        .Basique { background: rgba(16, 185, 129, 0.15); color: #6ee7b7; border: 1px solid rgba(16, 185, 129, 0.3); }

        .desc-text { font-size: 0.8rem; color: #94a3b8; max-width: 200px; line-height: 1.5; }

        .action-btn { 
            width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;
            border-radius: 10px; background: rgba(248, 113, 113, 0.1); color: #f87171; text-decoration: none; transition: 0.3s;
        }
        .action-btn:hover { background: #f87171; color: white; transform: scale(1.1); }

    </style>
</head>
<body>

    <div class="sidebar">
        <div class="logo">
            <i class="fas fa-bolt"></i>
            <span>W.T.M ADMIN</span>
        </div>

        <p class="menu-label">Main Menu</p>
        <a href="#" class="nav-link active"><i class="fas fa-th-large"></i> Dashboard</a>
        <a href="index.html" class="nav-link"><i class="fas fa-globe"></i> Hijery ny Site</a>
        
        <p class="menu-label">Management</p>
        <a href="#" class="nav-link"><i class="fas fa-users"></i> Mpanjifa</a>
        <a href="#" class="nav-link"><i class="fas fa-chart-line"></i> Statistiques</a>
        <a href="#" class="nav-link"><i class="fas fa-cog"></i> Settings</a>

        <a href="logout.php" class="nav-link logout-btn"><i class="fas fa-sign-out-alt"></i> Hivoaka</a>
    </div>

    <div class="main-container">
        <div class="top-bar">
            <h1>Dashboard</h1>
            <div class="user-profile">
                <i class="fas fa-user-circle"></i>
                <span>Admin Tech</span>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Kaomandy</h3>
                <div class="val"><?php echo $total_cmd; ?></div>
            </div>
            <div class="stat-card" style="--primary: #9d50bb">
                <h3>Vola Miditra (Est.)</h3>
                <div class="val">Calcul...</div>
            </div>
            <div class="stat-card" style="--primary: #10b981">
                <h3>System Status</h3>
                <div class="val">Active</div>
            </div>
        </div>

        <div class="card-table">
            <h3 style="margin-bottom: 25px;">Lisitry ny Kaomandy farany</h3>
            <table>
                <thead>
                    <tr>
                        <th>Mpanjifa</th>
                        <th>Karazana Site</th>
                        <th>Tolotra</th>
                        <th>Mombamomba</th>
                        <th>Daty</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <div class="client-info">
                                    <span class="client-name"><?php echo $row['anarana']; ?></span>
                                    <span class="client-phone"><i class="fas fa-phone-alt" style="font-size: 0.7rem;"></i> <?php echo $row['finday']; ?></span>
                                </div>
                            </td>
                            <td><i class="fas fa-laptop-code" style="margin-right: 8px; color: #64748b;"></i> <?php echo $row['karazana_site']; ?></td>
                            <td><span class="badge-tolotra <?php echo $row['tolotra']; ?>"><?php echo $row['tolotra']; ?></span></td>
                            <td><div class="desc-text"><?php echo substr($row['mombamomba'], 0, 50); ?>...</div></td>
                            <td><small style="color: #64748b;"><?php echo date('d M Y', strtotime($row['daty_nanaovana'])); ?></small></td>
                            <td>
                                <a href="admin.php?delete_id=<?php echo $row['id']; ?>" class="action-btn" onclick="return confirm('Hofafana ve?')">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" style="text-align: center;">Tsy misy kaomandy aloha izao.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>