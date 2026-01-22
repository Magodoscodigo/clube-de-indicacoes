<?php 
// Adicionar no início para evitar erro de memória
ini_set('memory_limit', '512M');
require '../api/painel_back.php'; 
$linkIndicacao = 'https://clubeindicacoes.iagomuniz.com.br/i/' . $user['codigo_indicacao'];

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Painel</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    :root {
        --primary: #4f46e5;
        --primary-dark: #4338ca;
        --success: #10b981;
        --success-dark: #059669;
        --danger: #ef4444;
        --warning: #f59e0b;
        --info: #3b82f6;
        --light: #f8fafc;
        --dark: #0f172a;
        --gray-50: #f8fafc;
        --gray-100: #f1f5f900;
        --gray-200: #e2e8f0;
        --gray-300: #cbd5e1;
        --gray-400: #94a3b8;
        --gray-500: #64748b;
        --gray-600: #475569;
        --gray-700: #334155;
        --gray-800: #1e293b;
        --radius-sm: 8px;
        --radius-md: 12px;
        --radius-lg: 16px;
        --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.1);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        --transition: all 0.2s ease-in-out;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
    }

    body {
        background-color: var(--light);
        color: var(--gray-700);
        min-height: 100vh;
        line-height: 1.6;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }

    .container {
        max-width: 90%;
        margin: 0 auto;
        padding: 22px 14px;
    }

    /* Header Principal */
    .main-header {
        background: var(--light);
        color: black;
        padding: 15px 30px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        position: sticky;
        top: 0;
        z-index: 1000;
    }

    .header-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        max-width: 1400px;
        margin: 0 auto;
    }

    .logo-section {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .logo-icon {
        background: #5c6bc0;
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .logo-text h1 {
        font-size: 24px;
        font-weight: 700;
        letter-spacing: 0.5px;
        margin-bottom: 2px;
    }

    .logo-text .subtitle {
        font-size: 14px;
        opacity: 0.9;
        font-weight: 400;
    }

    .user-controls {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 15px;
        background: rgba(255, 255, 255, 0);
        border-radius: 30px;
        transition: all 0.3s ease;
    }

    .user-info:hover {
        background: rgba(255, 255, 255, 0);
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: 2px solid rgba(0, 0, 0, 0.3);
        object-fit: cover;
    }

    .user-greeting {
        font-size: 16px;
        font-weight: 500;
    }

    .user-name {
        font-weight: 600;
        color: #000000;
    }

    .header-buttons {
        display: flex;
        gap: 10px;
    }

    .btn {
        padding: 10px 20px;
        border: none;
        border-radius: 25px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        font-size: 14px;
    }

    .btn-edit {
        background-color: #3948ab00;
        color: black;
    }

    .btn-edit:hover {
        background-color: #303f9f00;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .btn-logout {
        background-color: #e5383500;
        color: black;
    }

    .btn-logout:hover {
        background-color: #d32f2f00;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .toggle-icon {
        background: rgba(255, 255, 255, 0.1);
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .toggle-icon:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: rotate(90deg);
    }

    /* Dashboard Header */
    .dashboard-header {
        margin-bottom: 48px;
        animation: fadeIn 0.5s ease-out;
    }

    .dashboard-header h1 {
        font-size: 36px;
        color: var(--dark);
        margin-bottom: 12px;
        font-weight: 800;
        background: linear-gradient(135deg, var(--dark) 0%, var(--gray-700) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .dashboard-header p {
        color: var(--gray-500);
        font-size: 17px;
        max-width: 600px;
    }

    hr.divider {
        border: none;
        height: 1px;
        background: linear-gradient(90deg, transparent, var(--gray-300), transparent);
        margin: 40px 0;
        opacity: 0.5;
    }

    /* Referral Link Card */
    .referral-card {
        background: linear-gradient(135deg, #ffffff 0%, #fafbff 100%);
        border-radius: var(--radius-lg);
        padding: 32px;
        margin-bottom: 48px;
        box-shadow: var(--shadow-md);
        border: 1px solid var(--gray-200);
        position: relative;
        overflow: hidden;
        transition: var(--transition);
        animation: slideUp 0.4s ease-out;
    }

    .referral-card:hover {
        box-shadow: var(--shadow-lg);
        transform: translateY(-2px);
    }

    .referral-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary), var(--info));
    }

    .referral-card h2 {
        font-size: 22px;
        color: var(--dark);
        margin-bottom: 24px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .referral-card h2 i {
        color: var(--primary);
        background: var(--gray-100);
        padding: 10px;
        border-radius: 10px;
    }

    .referral-code-container {
        background: var(--gray-100);
        border: 2px solid var(--gray-200);
        border-radius: var(--radius-md);
        padding: 20px;
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: var(--transition);
    }

    .referral-code-container:hover {
        border-color: var(--primary);
        background: #f8f9ff;
    }

    .referral-info {
        flex: 1;
    }

    .code-label {
        font-size: 13px;
        color: var(--gray-500);
        margin-bottom: 6px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .referral-code {
        font-family: 'JetBrains Mono', 'Cascadia Code', 'Courier New', monospace;
        font-size: 20px;
        font-weight: 700;
        color: var(--dark);
        letter-spacing: 1px;
        padding: 4px 0;
    }

    .referral-link {
        color: var(--gray-500);
        font-size: 14px;
        margin-top: 8px;
        font-family: monospace;
        word-break: break-all;
        padding: 4px;
        background: rgba(255, 255, 255, 0.7);
        border-radius: 4px;
        display: inline-block;
    }

    .copy-btn {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        color: white;
        border: none;
        padding: 12px 28px;
        border-radius: var(--radius-sm);
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: var(--transition);
        font-size: 15px;
        box-shadow: 0 2px 4px rgba(79, 70, 229, 0.2);
        white-space: nowrap;
    }

    .copy-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
    }

    .copy-btn:active {
        transform: translateY(0);
    }

    .share-section {
        margin-top: 28px;
        padding-top: 24px;
        border-top: 1px solid var(--gray-200);
    }

    .share-label {
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 16px;
        display: block;
        font-size: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .share-buttons {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .share-btn {
        background: white;
        border: 2px solid var(--gray-200);
        color: var(--gray-600);
        padding: 12px 24px;
        border-radius: var(--radius-sm);
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: var(--transition);
        font-size: 14px;
        flex: 1;
        min-width: 140px;
        justify-content: center;
    }

    .share-btn:hover {
        background: var(--gray-100);
        border-color: var(--primary);
        color: var(--primary);
        transform: translateY(-1px);
    }

    .share-btn.whatsapp:hover {
        background: #25D366;
        border-color: #25D366;
        color: white;
    }

    .share-btn.email:hover {
        background: var(--danger);
        border-color: var(--danger);
        color: white;
    }

    .share-btn.facebook:hover {
        background: #1877F2;
        border-color: #1877F2;
        color: white;
    }

    .share-btn.link:hover {
        background: var(--info);
        border-color: var(--info);
        color: white;
    }

    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
        margin-bottom: 48px;
        animation: fadeIn 0.6s ease-out 0.1s both;
    }

    .stat-card {
        background: white;
        border-radius: var(--radius-md);
        padding: 28px;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--gray-200);
        transition: var(--transition);
        position: relative;
        overflow: hidden;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
        border-color: var(--primary);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, var(--primary), transparent);
        opacity: 0;
        transition: var(--transition);
    }

    .stat-card:hover::before {
        opacity: 1;
    }

    .stat-card h3 {
        font-size: 13px;
        color: var(--gray-500);
        margin-bottom: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .stat-number {
        font-size: 40px;
        font-weight: 800;
        color: var(--dark);
        line-height: 1;
        letter-spacing: -0.5px;
    }

    .stat-card.commission .stat-number {
        color: var(--success);
        background: linear-gradient(135deg, var(--success) 0%, #34d399 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* Referrals Table */
    .referrals-section {
        background: white;
        border-radius: var(--radius-lg);
        padding: 32px;
        margin-bottom: 48px;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--gray-200);
        animation: fadeIn 0.7s ease-out 0.2s both;
    }

    .referrals-section h2 {
        font-size: 26px;
        color: var(--dark);
        margin-bottom: 28px;
        font-weight: 700;
        padding-bottom: 16px;
        border-bottom: 2px solid var(--gray-100);
    }

    table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    thead {
        background: var(--gray-100);
        border-radius: var(--radius-sm) var(--radius-sm) 0 0;
    }

    th {
        text-align: left;
        padding: 20px 24px;
        font-weight: 700;
        color: var(--gray-600);
        border-bottom: 2px solid var(--gray-200);
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 1px;
        position: relative;
    }

    th:not(:last-child)::after {
        content: '';
        position: absolute;
        right: 0;
        top: 20px;
        bottom: 20px;
        width: 1px;
        background: var(--gray-300);
    }

    td {
        padding: 22px 24px;
        border-bottom: 1px solid var(--gray-100);
        color: var(--gray-700);
        font-size: 15px;
        font-weight: 500;
        transition: var(--transition);
    }

    tbody tr {
        transition: var(--transition);
    }

    tbody tr:hover {
        background: var(--gray-50);
        transform: scale(1.01);
    }

    tbody tr:last-child td {
        border-bottom: none;
    }

    /* User Section */
    .user-section {
        background: white;
        border-radius: var(--radius-lg);
        padding: 32px;
        margin-bottom: 40px;
        box-shadow: var(--shadow-md);
        border: 1px solid var(--gray-200);
        display: flex;
        align-items: center;
        gap: 28px;
        transition: var(--transition);
        animation: fadeIn 0.8s ease-out 0.3s both;
    }

    .user-section:hover {
        box-shadow: var(--shadow-lg);
    }

    .avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid var(--success);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        transition: var(--transition);
    }

    .user-section:hover .avatar {
        transform: scale(1.05);
        border-color: var(--primary);
    }

    .user-info h2 {
        color: var(--dark);
        margin-bottom: 12px;
        font-size: 28px;
        font-weight: 800;
    }

    .user-info p {
        color: var(--gray-500);
        margin-bottom: 8px;
        font-size: 15px;
        font-weight: 500;
    }

    .user-info code {
        background: var(--gray-100);
        color: var(--primary);
        padding: 10px 20px;
        border-radius: var(--radius-sm);
        font-family: 'JetBrains Mono', monospace;
        font-size: 14px;
        border: 2px solid var(--gray-200);
        display: inline-block;
        margin-top: 12px;
        word-break: break-all;
        font-weight: 600;
        transition: var(--transition);
    }

    .user-info code:hover {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
    }

    /* Stats Cards */
    .stats-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 24px;
        margin-bottom: 40px;
        animation: fadeIn 0.9s ease-out 0.4s both;
    }

    .stats-card {
        background: white;
        border-radius: var(--radius-md);
        padding: 28px;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--gray-200);
        transition: var(--transition);
        position: relative;
        overflow: hidden;
    }

    .stats-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-md);
    }

    .stats-card:nth-child(1) {
        border-left: 4px solid var(--primary);
    }

    .stats-card:nth-child(2) {
        border-left: 4px solid var(--success);
    }

    .stats-card h3 {
        color: var(--gray-500);
        font-size: 14px;
        margin-bottom: 16px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .stats-card h1 {
        font-size: 42px;
        font-weight: 800;
        color: var(--dark);
        line-height: 1;
    }

    .green {
        color: var(--success) !important;
        background: linear-gradient(135deg, var(--success) 0%, #34d399 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* Profile Form */
    .profile-form {
        background: white;
        border-radius: var(--radius-lg);
        padding: 32px;
        margin-bottom: 40px;
        box-shadow: var(--shadow-md);
        border: 1px solid var(--gray-200);
        animation: fadeIn 1s ease-out 0.5s both;
    }

    .profile-form h3 {
        font-size: 24px;
        color: var(--dark);
        margin-bottom: 28px;
        font-weight: 700;
        padding-bottom: 16px;
        border-bottom: 2px solid var(--gray-100);
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .form-row {
        display: flex;
        align-items: center;
        margin-bottom: 16px;
        padding: 20px;
        background: var(--gray-100);
        border-radius: var(--radius-md);
        transition: var(--transition);
        border: 2px solid transparent;
    }

    .form-row:hover {
        background: #f8f9ff;
        border-color: var(--gray-200);
    }

    .form-label {
        min-width: 140px;
        color: var(--gray-600);
        font-weight: 600;
        font-size: 15px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-value {
        flex: 1;
        color: var(--dark);
        font-size: 16px;
        font-weight: 500;
        padding: 0 12px;
    }

    .form-input {
        flex: 1;
        display: none;
        padding: 12px 20px;
        border: 2px solid var(--gray-300);
        border-radius: var(--radius-sm);
        font-size: 16px;
        background: white;
        color: var(--dark);
        transition: var(--transition);
        font-weight: 500;
    }

    .form-input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        background: white;
    }

    .edit-btn {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: var(--radius-sm);
        cursor: pointer;
        font-weight: 600;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: var(--transition);
        box-shadow: 0 2px 4px rgba(79, 70, 229, 0.2);
        margin-left: 12px;
    }

    .edit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
    }

    .save-btn {
        background: linear-gradient(135deg, var(--success) 0%, var(--success-dark) 100%);
        color: white;
        border: none;
        padding: 16px 40px;
        border-radius: var(--radius-sm);
        cursor: pointer;
        font-weight: 700;
        font-size: 16px;
        margin-top: 32px;
        display: none;
        align-items: center;
        gap: 12px;
        transition: var(--transition);
        box-shadow: 0 4px 6px rgba(16, 185, 129, 0.2);
        float: right;
    }

    .save-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(16, 185, 129, 0.3);
    }

    .save-btn:active {
        transform: translateY(0);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 80px 40px;
        color: var(--gray-500);
    }

    .empty-state i {
        font-size: 64px;
        margin-bottom: 24px;
        color: var(--gray-300);
        opacity: 0.7;
    }

    .empty-state p {
        font-size: 20px;
        margin-bottom: 12px;
        color: var(--gray-600);
        font-weight: 600;
    }

    .empty-state .subtext {
        font-size: 15px;
        color: var(--gray-500);
        margin-top: 8px;
        max-width: 400px;
        margin-left: auto;
        margin-right: auto;
        line-height: 1.6;
    }

    .highlight {
        color: var(--primary);
        font-weight: 700;
        background: var(--gray-100);
        padding: 4px 12px;
        border-radius: 20px;
        display: inline-block;
        margin: 8px 0;
    }

    /* Form Actions */
    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 20px;
    }

    .cancel-btn {
        padding: 10px 20px;
        background-color: #f44336;
        color: white;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .cancel-btn:hover {
        background-color: #d32f2f;
    }

    .edit-profile-toggle {
        margin-top: 10px;
        padding: 8px 16px;
        background-color: #4CAF50;
        color: white;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .edit-profile-toggle:hover {
        background-color: #45a049;
    }

    /* Animations */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }

    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .container {
            padding: 24px 20px;
        }
        
        .header-container {
            padding: 0 20px;
        }
    }

    @media (max-width: 1024px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .share-btn {
            min-width: calc(50% - 12px);
        }
    }

    @media (max-width: 768px) {
        .container {
            padding: 20px 16px;
        }
        
        .dashboard-header h1 {
            font-size: 28px;
        }
        
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .share-buttons {
            flex-direction: column;
        }
        
        .share-btn {
            width: 100%;
            min-width: auto;
        }
        
        .referral-code-container {
            flex-direction: column;
            align-items: stretch;
            gap: 16px;
        }
        
        .copy-btn {
            width: 100%;
            justify-content: center;
        }
        
        .user-section {
            flex-direction: column;
            text-align: center;
            gap: 20px;
        }
        
        .form-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }
        
        .form-label {
            min-width: auto;
        }
        
        .form-input, .form-value {
            width: 100%;
        }
        
        .edit-btn {
            align-self: stretch;
            margin-left: 0;
            margin-top: 8px;
            justify-content: center;
        }
        
        .save-btn {
            width: 100%;
            justify-content: center;
            float: none;
        }
        
        table {
            display: block;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        
        .stats-cards {
            grid-template-columns: 1fr;
        }
        
        .stats-card h1 {
            font-size: 36px;
        }
        
        .stat-number {
            font-size: 36px;
        }
        
        /* Header Responsive */
        .header-container {
            flex-direction: column;
            gap: 15px;
        }
        
        .user-controls {
            width: 100%;
            justify-content: space-between;
        }
        
        .logo-text h1 {
            font-size: 20px;
        }
        
        .btn {
            padding: 8px 15px;
            font-size: 13px;
        }
    }

    @media (max-width: 480px) {
        .dashboard-header h1 {
            font-size: 24px;
        }
        
        .referral-card {
            padding: 24px 20px;
        }
        
        .referral-code {
            font-size: 18px;
        }
        
        .stats-card, .stat-card {
            padding: 24px 20px;
        }
        
        .main-header {
            padding: 15px 20px;
        }
    }

    /* Utility Classes */
    .text-center { text-align: center; }
    .text-right { text-align: right; }
    .mt-1 { margin-top: 4px; }
    .mt-2 { margin-top: 8px; }
    .mt-3 { margin-top: 12px; }
    .mt-4 { margin-top: 16px; }
    .mt-5 { margin-top: 24px; }
    .mb-1 { margin-bottom: 4px; }
    .mb-2 { margin-bottom: 8px; }
    .mb-3 { margin-bottom: 12px; }
    .mb-4 { margin-bottom: 16px; }
    .mb-5 { margin-bottom: 24px; }
    .p-1 { padding: 4px; }
    .p-2 { padding: 8px; }
    .p-3 { padding: 12px; }
    .p-4 { padding: 16px; }
    .p-5 { padding: 24px; }

    /* Scrollbar Styling */
    ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    ::-webkit-scrollbar-track {
        background: var(--gray-100);
        border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb {
        background: var(--gray-400);
        border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: var(--gray-500);
    }
</style>
</head>

<body>

<?php
// Verifique se o usuário está logado
$usuarioLogado = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : null;
?>

<!-- Header Principal -->
<header class="main-header">
    <div class="header-container">
        <!-- Logo e Título -->
        <div class="logo-section">
            <div class="logo-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="logo-text">
                <h1>Club de Indicações</h1>
                <div class="subtitle">Sistema de Indicações e Recompensas</div>
            </div>
        </div>

        <!-- Usuário e Controles -->
        <div class="user-controls">
            <!-- Ícone de alternância (↔) -->


            <!-- Informações do usuário -->
            <div class="user-info">
                <img src="../uploads/<?= htmlspecialchars($user['foto'] ?? 'default.png') ?>" 
                     alt="Foto do perfil" 
                     class="user-avatar"
                     onerror="this.src='../uploads/default.png'">
                <div class="user-greeting">
                    Olá, <span class="user-name"><?= htmlspecialchars($user['nome'] ?? 'Usuário') ?></span>
                </div>
            </div>

            <!-- Botões -->
            <div class="header-buttons">
                <button class="btn btn-edit" onclick="toggleProfileForm()">
                    <i class="fas fa-edit"></i> Editar Perfil
                </button>
                <a href="../logout.php" class="btn btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Sair
                </a>
            </div>
        </div>
    </div>
</header>
    <!-- Perfil (Inicialmente escondido) -->
    <div class="profile-form" id="profileForm" style="display: none;">
        <h3><i class="fas fa-user-circle"></i> Editar Perfil</h3>
        <form method="POST" enctype="multipart/form-data">
            <?php
            $campos = [
                'nome' => ['Nome', 'fas fa-user'],
                'email' => ['Email', 'fas fa-envelope'],
                'telefone' => ['Telefone', 'fas fa-phone'],
                'pix' => ['Pix', 'fas fa-qrcode'],
                'banco' => ['Banco', 'fas fa-university'],
                'agencia' => ['Agência', 'fas fa-hashtag'],
                'conta' => ['Conta', 'fas fa-credit-card']
            ];
            
            foreach($campos as $c => [$label, $icon]):
                $value = $user[$c] ?? '-';
            ?>
            <div class="form-row">
                <span class="form-label"><i class="<?= $icon ?>"></i> <?= $label ?></span>
                <strong class="form-value" id="txt_<?= $c ?>"><?= htmlspecialchars($value) ?></strong>
                <input class="form-input" name="<?= $c ?>" id="inp_<?= $c ?>" 
                       value="<?= htmlspecialchars($user[$c] ?? '') ?>">
                <button type="button" class="edit-btn" onclick="editarCampo('<?= $c ?>')">
                    <i class="fas fa-edit"></i> Editar
                </button>
            </div>
            <?php endforeach; ?>

            <div class="form-row">
                <span class="form-label"><i class="fas fa-camera"></i> Foto</span>
                <strong class="form-value" id="txt_foto">Alterar foto</strong>
                <input type="file" class="form-input" name="foto" id="inp_foto" accept="image/*">
                <button type="button" class="edit-btn" onclick="editarCampo('foto')">
                    <i class="fas fa-edit"></i> Editar
                </button>
            </div>

            <div class="form-actions">
                <button class="save-btn" id="btnSalvar" name="salvar">
                    <i class="fas fa-save"></i> Salvar alterações
                </button>
                <button type="button" class="cancel-btn" onclick="toggleProfileForm()">
                    <i class="fas fa-times"></i> Cancelar
                </button>
            </div>
        </form>
    </div>
<div class="container">

    <!-- Cabeçalho da Dashboard -->
    <div class="dashboard-header">
        <h1>Bem-vindo ao seu Painel, <?= htmlspecialchars($user['nome'] ?? 'Usuário') ?></h1>
        <p>Acompanhe suas indicações e comissões em um só lugar.</p>
    </div>

    <hr class="divider">

    <!-- Seu Link de Indicação -->
    <div class="referral-card">
        <h2><i class="fas fa-link"></i> Seu Link de Indicação</h2>
        <div class="referral-code-container">
            <div class="referral-info">
                <div class="referral-link"><code><?= htmlspecialchars($linkIndicacao) ?></code>
</div>
            </div>
            <button class="copy-btn" id="copyBtn">
                <i class="far fa-copy"></i> Copiar Link
            </button>
        </div>
        <div class="share-section">
            <span class="share-label"><i class="fas fa-share-alt"></i> Compartilhar</span>
            <div class="share-buttons">
                <button class="share-btn whatsapp">
                    <i class="fab fa-whatsapp"></i> WhatsApp
                </button>
                <button class="share-btn link">
                    <i class="fas fa-link"></i> Copiar Link
                </button>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <h3><i class="fas fa-users"></i> Total de Indicações</h3>
            <div class="stat-number"><?= $totalProjetos ?? 0 ?></div>
        </div>
        <div class="stat-card">
            <h3><i class="fas fa-spinner"></i> Em Andamento</h3>
            <div class="stat-number"><?= $emAndamento ?? 0 ?></div>
        </div>
        <div class="stat-card">
            <h3><i class="fas fa-check-circle"></i> Convertidas</h3>
            <div class="stat-number"><?= $convertidas ?? 0 ?></div>
        </div>
        <div class="stat-card commission">
            <h3><i class="fas fa-coins"></i> Comissão Acumulada</h3>
            <div class="stat-number">R$<?= number_format($total ?? 0, 2, ',', '.') ?></div>
        </div>
    </div>

    <!-- Tabela de Indicações -->
    <div class="referrals-section">
        <h2><i class="fas fa-list"></i> Suas Indicações</h2>
        <table>
            <thead>
                <tr>
                    <th>Indicado</th>
                    <th>Data</th>
                    <th>Status</th>
                    <th>Comissão</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($projetos)): ?>
                    <?php foreach ($projetos as $r): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['nome'] ?? '') ?></td>
                        <td>
                            <?php
                            // Método seguro usando DateTime
                            if (!empty($r['created_at'])) {
                                $data = DateTime::createFromFormat('Y-m-d H:i:s', $r['created_at']);
                                if ($data) {
                                    echo $data->format('d/m/Y H:i');
                                } else {
                                    echo date('d/m/Y H:i', strtotime($r['created_at']));
                                }
                            } else {
                                echo '--/--/----';
                            }
                            ?>
                        </td>
                        <td><?= ($r['pago'] ?? false) ? '✅' : '⏳' ?></td>
                        <td class="green">R$ <?= number_format($r['comissao'] ?? 0, 2, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center p-5">
                            <div style="color: var(--gray-400);">
                                <i class="fas fa-inbox" style="font-size: 48px; margin-bottom: 16px;"></i>
                                <p>Nenhum projeto encontrado.</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    




</div>

<script>
function toggleProfileForm() {
    const form = document.getElementById('profileForm');
    const toggleBtn = document.querySelector('.btn-edit');
    
    if (form.style.display === 'none' || form.style.display === '') {
        form.style.display = 'block';
        toggleBtn.innerHTML = '<i class="fas fa-times"></i> Fechar Edição';
        toggleBtn.classList.remove('btn-edit');
        toggleBtn.classList.add('btn-logout');
    } else {
        form.style.display = 'none';
        toggleBtn.innerHTML = '<i class="fas fa-edit"></i> Editar Perfil';
        toggleBtn.classList.remove('btn-logout');
        toggleBtn.classList.add('btn-edit');
    }
}

function editarCampo(campo) {
    const txtElement = document.getElementById('txt_' + campo);
    const inpElement = document.getElementById('inp_' + campo);
    const btnSalvar = document.getElementById('btnSalvar');
    
    if (txtElement && inpElement) {
        txtElement.style.display = 'none';
        inpElement.style.display = 'block';
        
        if (campo !== 'foto') {
            inpElement.focus();
            inpElement.select();
        }
        
        btnSalvar.style.display = 'flex';
        
        // Animação
        txtElement.parentElement.style.borderColor = '#4f46e5';
        txtElement.parentElement.style.boxShadow = '0 0 0 3px rgba(79, 70, 229, 0.1)';
    }
}

// Copiar código
document.getElementById('copyBtn').addEventListener('click', async function() {
    const referralCode = '<?= htmlspecialchars($user['codigo_indicacao']) ?>';
    const link = `https://clubeindicacoes.iagomuniz.com.br/i/${referralCode}`;
    
    try {
        await navigator.clipboard.writeText(link);
        
        const originalHTML = this.innerHTML;
        this.innerHTML = '<i class="fas fa-check"></i> Copiado!';
        this.style.background = 'linear-gradient(135deg, #10b981 0%, #059669 100%)';
        
        setTimeout(() => {
            this.innerHTML = originalHTML;
            this.style.background = '';
        }, 2000);
    } catch (err) {
        console.error('Erro ao copiar:', err);
        
        // Fallback para navegadores antigos
        const tempInput = document.createElement('input');
        tempInput.value = link;
        document.body.appendChild(tempInput);
        tempInput.select();
        document.execCommand('copy');
        document.body.removeChild(tempInput);
        
        alert('Link copiado para a área de transferência!');
    }
});

// Compartilhar
document.querySelectorAll('.share-btn').forEach(button => {
    button.addEventListener('click', function() {
        const platform = this.classList[1];
        const referralCode = '<?= htmlspecialchars($user['codigo_indicacao']) ?>';
        const link = `https://clubeindicacoes.iagomuniz.com.br/i/${referralCode}`;
        const message = `Confira este serviço! Use meu link de indicação: ${referralCode}`;
        
        let shareUrl = '';
        
        switch(platform) {
            case 'whatsapp':
                shareUrl = `https://wa.me/?text=${encodeURIComponent(message + ' ' + link)}`;
                window.open(shareUrl, '_blank', 'width=600,height=400');
                break;

            case 'link':
                navigator.clipboard.writeText(link).then(() => {
                    const notification = document.createElement('div');
                    notification.style.cssText = `
                        position: fixed;
                        top: 20px;
                        right: 20px;
                        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
                        color: white;
                        padding: 16px 24px;
                        border-radius: 8px;
                        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                        z-index: 1000;
                        font-weight: 600;
                        display: flex;
                        align-items: center;
                        gap: 10px;
                        animation: slideIn 0.3s ease-out;
                    `;
                    notification.innerHTML = '<i class="fas fa-check"></i> Link copiado para a área de transferência!';
                    document.body.appendChild(notification);
                    
                    setTimeout(() => {
                        notification.style.animation = 'slideOut 0.3s ease-out';
                        setTimeout(() => notification.remove(), 300);
                    }, 3000);
                });
                break;
        }
    }); 
});

// Preview de imagem ao alterar foto
document.getElementById('inp_foto').addEventListener('change', function(e) {
    if (this.files && this.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.querySelector('.avatar').src = e.target.result;
            document.querySelector('.user-avatar').src = e.target.result;
        }
        reader.readAsDataURL(this.files[0]);
    }
});
</script>

</body>
</html>