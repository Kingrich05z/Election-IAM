<?php
/**
 * Modal d'historique des actions
 * Page HTML pour la modal d'historique temps réel
 */

session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'super-admin') {
    header("Location: super_admin_login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique des actions | Super-Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-green: #1a5c2e;
            --accent-green: #8db542;
            --light-green: #b4cc42;
            --danger-red: #dc1414;
            --text-white: #ffffff;
            --text-light: rgba(255, 255, 255, 0.7);
            --dark-bg: #0a1411;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('../images/Iam%20arr.jpg') no-repeat center center/cover;
            background-attachment: fixed;
            color: var(--text-white);
            min-height: 100vh;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(26, 92, 46, 0.85) 0%, rgba(10, 20, 17, 0.9) 100%);
            pointer-events: none;
            z-index: -1;
        }

        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(5px);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            padding: 20px;
        }

        .modal-container {
            background: linear-gradient(135deg, rgba(26, 92, 46, 0.95) 0%, rgba(37, 56, 88, 0.95) 100%);
            border: 2px solid rgba(141, 181, 66, 0.4);
            border-radius: 20px;
            width: 100%;
            max-width: 900px;
            max-height: 85vh;
            display: flex;
            flex-direction: column;
            backdrop-filter: blur(10px);
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.7);
            animation: slideUp 0.4s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 25px;
            border-bottom: 1px solid rgba(141, 181, 66, 0.3);
            flex-shrink: 0;
        }

        .modal-header h2 {
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--text-white);
        }

        .modal-header h2 i {
            color: var(--accent-green);
        }

        .modal-close {
            background: none;
            border: none;
            color: var(--text-light);
            font-size: 1.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
        }

        .modal-close:hover {
            background: rgba(141, 181, 66, 0.2);
            color: var(--accent-green);
        }

        .modal-content {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .modal-content::-webkit-scrollbar {
            width: 8px;
        }

        .modal-content::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.2);
            border-radius: 10px;
        }

        .modal-content::-webkit-scrollbar-thumb {
            background: var(--accent-green);
            border-radius: 10px;
        }

        .modal-content::-webkit-scrollbar-thumb:hover {
            background: var(--light-green);
        }

        .log-entry {
            background: rgba(141, 181, 66, 0.1);
            border-left: 4px solid var(--accent-green);
            border-radius: 8px;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            transition: all 0.3s ease;
            animation: fadeIn 0.3s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateX(-10px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .log-entry:hover {
            background: rgba(141, 181, 66, 0.2);
            border-left-color: var(--light-green);
        }

        .log-entry.warning {
            border-left-color: var(--danger-red);
            background: rgba(220, 20, 20, 0.1);
        }

        .log-entry.warning:hover {
            background: rgba(220, 20, 20, 0.15);
            border-left-color: #ff6666;
        }

        .log-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--accent-green);
            color: var(--primary-green);
            border-radius: 8px;
            flex-shrink: 0;
            font-weight: bold;
            font-size: 0.9rem;
        }

        .log-entry.warning .log-icon {
            background: var(--danger-red);
            color: white;
        }

        .log-details {
            flex: 1;
            min-width: 0;
        }

        .log-admin {
            font-weight: 700;
            color: var(--accent-green);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .log-action {
            font-weight: 600;
            margin: 5px 0;
            color: var(--text-white);
        }

        .log-description {
            font-size: 0.85rem;
            color: var(--text-light);
            margin-top: 5px;
        }

        .log-meta {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 8px;
            white-space: nowrap;
        }

        .log-time {
            font-size: 0.85rem;
            color: var(--text-light);
            font-weight: 600;
        }

        .log-type {
            font-size: 0.7rem;
            background: rgba(141, 181, 66, 0.3);
            padding: 4px 8px;
            border-radius: 4px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: 1px solid rgba(141, 181, 66, 0.5);
        }

        .log-entry.warning .log-type {
            background: rgba(220, 20, 20, 0.3);
            border-color: rgba(220, 20, 20, 0.5);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-light);
        }

        .empty-state i {
            font-size: 3rem;
            color: var(--accent-green);
            margin-bottom: 15px;
            opacity: 0.5;
        }

        .empty-state p {
            font-size: 1rem;
        }

        .modal-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 25px;
            border-top: 1px solid rgba(141, 181, 66, 0.3);
            flex-shrink: 0;
            gap: 15px;
        }

        .footer-info {
            font-size: 0.85rem;
            color: var(--text-light);
        }

        .footer-buttons {
            display: flex;
            gap: 10px;
        }

        .btn-footer {
            padding: 8px 16px;
            border: 1px solid rgba(141, 181, 66, 0.4);
            background: rgba(141, 181, 66, 0.15);
            color: var(--accent-green);
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-footer:hover {
            background: rgba(141, 181, 66, 0.3);
            border-color: rgba(141, 181, 66, 0.7);
        }

        .btn-footer.danger {
            border-color: rgba(220, 20, 20, 0.4);
            background: rgba(220, 20, 20, 0.15);
            color: var(--danger-red);
        }

        .btn-footer.danger:hover {
            background: rgba(220, 20, 20, 0.3);
            border-color: rgba(220, 20, 20, 0.7);
        }

        .live-indicator {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--accent-green);
            font-weight: 600;
            font-size: 0.85rem;
        }

        .live-dot {
            width: 8px;
            height: 8px;
            background: var(--accent-green);
            border-radius: 50%;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        @media (max-width: 768px) {
            .modal-container {
                max-height: 90vh;
            }

            .log-entry {
                flex-direction: column;
            }

            .log-meta {
                flex-direction: row;
                justify-content: space-between;
                width: 100%;
            }

            .modal-header {
                padding: 20px;
            }

            .modal-header h2 {
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>
    <div class="modal-overlay" onclick="closeHistoryModal(event)">
        <div class="modal-container" onclick="event.stopPropagation()">
            <div class="modal-header">
                <h2><i class="fas fa-history"></i> Historique des actions</h2>
                <button class="modal-close" onclick="closeHistoryModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="modal-content" id="logContent">
                <div class="empty-state">
                    <i class="fas fa-spinner fa-spin"></i>
                    <p>Chargement des actions...</p>
                </div>
            </div>

            <div class="modal-footer">
                <div class="live-indicator">
                    <span class="live-dot"></span>
                    En direct
                </div>
                <div class="footer-info" id="logCountInfo">0 action(s)</div>
                <div class="footer-buttons">
                    <button class="btn-footer" onclick="refreshLogs()">
                        <i class="fas fa-sync-alt"></i> Actualiser
                    </button>
                    <button class="btn-footer danger" onclick="clearLogs()">
                        <i class="fas fa-trash"></i> Effacer
                    </button>
                    <button class="btn-footer" onclick="closeHistoryModal()">
                        Fermer
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let autoRefreshInterval = null;

        // Charger les logs au démarrage
        document.addEventListener('DOMContentLoaded', () => {
            refreshLogs();
            // Auto-refresh toutes les 3 secondes
            autoRefreshInterval = setInterval(refreshLogs, 3000);
        });

        function refreshLogs() {
            fetch('activity_logs.php?action=get&limit=100')
                .then(r => r.json())
                .then(data => {
                    if (data.success && data.logs) {
                        displayLogs(data.logs);
                        updateLogCount(data.count);
                    }
                })
                .catch(err => console.error('Erreur:', err));
        }

        function displayLogs(logs) {
            const container = document.getElementById('logContent');
            
            if (logs.length === 0) {
                container.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <p>Aucune action enregistrée</p>
                    </div>
                `;
                return;
            }

            const logsHtml = logs.map(log => {
                const isWarning = log.is_warning ? 'warning' : '';
                const timeObj = new Date(log.timestamp);
                const timeStr = timeObj.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
                const dateStr = timeObj.toLocaleDateString('fr-FR');
                
                let icon = '⚙️';
                if (log.type.includes('VOTE')) icon = '🗳️';
                if (log.type.includes('PUBLISH')) icon = '📢';
                if (log.type.includes('ADMIN')) icon = '👤';
                if (log.type.includes('ANNOUNCE')) icon = '📣';
                if (log.is_warning) icon = '⚠️';

                return `
                    <div class="log-entry ${isWarning}">
                        <div class="log-icon">${icon}</div>
                        <div class="log-details">
                            <div class="log-admin">${escapeHtml(log.admin)}</div>
                            <div class="log-action">${escapeHtml(log.type)}</div>
                            <div class="log-description">${escapeHtml(log.details)}</div>
                        </div>
                        <div class="log-meta">
                            <div class="log-time">${timeStr}</div>
                            <div class="log-type">${escapeHtml(log.type.substring(0, 10))}</div>
                        </div>
                    </div>
                `;
            }).join('');

            container.innerHTML = logsHtml;
        }

        function updateLogCount(count) {
            document.getElementById('logCountInfo').textContent = count + ' action(s)';
        }

        function clearLogs() {
            if (!confirm('⚠️ Êtes-vous sûr? Cette action ne peut pas être annulée.')) return;
            
            fetch('activity_logs.php?action=clear', { method: 'POST' })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        refreshLogs();
                        alert('✓ Historique effacé');
                    }
                });
        }

        function closeHistoryModal(event) {
            if (event && event.target !== event.currentTarget) return;
            clearInterval(autoRefreshInterval);
            window.close();
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    </script>
</body>
</html>
