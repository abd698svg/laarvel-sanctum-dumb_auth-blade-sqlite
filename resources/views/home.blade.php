<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: #333;
        }
        
        .container {
            width: 100%;
            max-width: 900px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .header {
            text-align: center;
            margin-bottom: 40px;
            color: white;
        }
        
        .header h1 {
            font-size: 48px;
            margin-bottom: 10px;
            font-weight: 700;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }
        
        .header p {
            font-size: 20px;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .dashboard {
            background: white;
            border-radius: 20px;
            padding: 50px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            width: 100%;
            margin-bottom: 30px;
        }
        
        .user-welcome {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .user-welcome h2 {
            color: #333;
            font-size: 32px;
            margin-bottom: 10px;
        }
        
        .user-welcome p {
            color: #666;
            font-size: 18px;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .feature-card {
            background: #f7fafc;
            border-radius: 12px;
            padding: 25px;
            border-left: 4px solid #667eea;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.1);
        }
        
        .feature-card h3 {
            color: #2d3748;
            margin-bottom: 10px;
            font-size: 20px;
        }
        
        .feature-card p {
            color: #4a5568;
            line-height: 1.5;
        }
        
        .icon {
            font-size: 28px;
            margin-bottom: 15px;
            color: #667eea;
        }
        
        .user-info {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
        }
        
        .user-info h3 {
            margin-bottom: 15px;
            font-size: 22px;
        }
        
        .user-info p {
            margin-bottom: 8px;
            display: flex;
            align-items: center;
        }
        
        .user-info .label {
            font-weight: 600;
            min-width: 120px;
            display: inline-block;
        }
        
        .actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 15px 30px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 180px;
            cursor: pointer;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        
        .btn-secondary {
            background: transparent;
            color: #667eea;
            border: 2px solid #667eea;
        }
        
        .btn-secondary:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            transform: translateY(-2px);
        }
        
        .btn-logout {
            background: #e53e3e;
            color: white;
            border: none;
        }
        
        .btn-logout:hover {
            background: #c53030;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(229, 62, 62, 0.2);
        }
        
        .alerts {
            width: 100%;
            max-width: 900px;
            margin-bottom: 20px;
        }
        
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 15px;
            border: 1px solid transparent;
            animation: slideIn 0.3s ease;
        }
        
        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
        }
        
        .alert-info {
            color: #0c5460;
            background-color: #d1ecf1;
            border-color: #bee5eb;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .guest-welcome {
            text-align: center;
            padding: 50px;
        }
        
        .guest-welcome h2 {
            font-size: 36px;
            margin-bottom: 20px;
            color: #333;
        }
        
        .guest-welcome p {
            font-size: 18px;
            color: #666;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        
        .hero-actions {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin-top: 30px;
        }
        
        @media (max-width: 768px) {
            .dashboard {
                padding: 30px 20px;
            }
            
            .header h1 {
                font-size: 36px;
            }
            
            .header p {
                font-size: 18px;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
            }
            
            .actions {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                max-width: 300px;
            }
            
            .hero-actions {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="alerts">
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            </div>
        @endif
        
        @if(session('error'))
            <div class="alerts">
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            </div>
        @endif
        
        <div class="header">
            <h1>Welcome Home</h1>
        </div>
            <div class="dashboard">
                {{-- Display current token (for debugging) --}}
                @if(isset($currentToken))
                    <div class="token-info" style="display: none;">
                        <p>Token loaded: {{ substr($currentToken, 0, 20) }}...</p>
                    </div>
                @endif
                <div class="user-welcome">
                    <h2>Welcome back! 👋</h2>
                    <p>Here's what's happening with your account today.</p>
                </div>
                
                    <form method="POST" action="{{ route('logout.store') }}" style="display: inline;">
                        @csrf
                        <input type="hidden" name="currentToken" value="{{ $currentToken }}">
                        <button type="submit" class="btn btn-logout">
                            Logout
                        </button>
                    </form>
            </div>
    </div>
    
    <script>
        // Simple animations for alerts
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-hide alerts after 5 seconds
            setTimeout(() => {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(alert => {
                    alert.style.transition = 'opacity 0.5s ease';
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 500);
                });
            }, 5000);
            
            // Add click to dismiss
            document.querySelectorAll('.alert').forEach(alert => {
                alert.addEventListener('click', function() {
                    this.style.opacity = '0';
                    setTimeout(() => this.remove(), 500);
                });
            });
        });
    </script>
</body>
</html>