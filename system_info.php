<?php
/* ============================================
   CompanyFlow - System Information Display
   Windows 11 Style System Specs Viewer
   ============================================ */

// Your actual system specifications
$systemInfo = [
    'general' => [
        'OS Name' => 'Microsoft Windows 11 Home Single Language',
        'Version' => '10.0.26100 Build 26100',
        'OS Manufacturer' => 'Microsoft Corporation',
        'System Name' => 'MSI',
        'System Manufacturer' => 'Micro-Star International Co., Ltd.',
        'System Model' => 'GF63 Thin 10UC',
        'System Type' => 'x64-based PC',
        'System SKU' => '16R5.1'
    ],
    'processor' => [
        'Processor' => 'Intel(R) Core(TM) i5-10500H CPU @ 2.50GHz',
        'Speed' => '2496 Mhz',
        'Cores' => '6 Core(s)',
        'Logical Processors' => '12 Logical Processor(s)'
    ],
    'memory' => [
        'Installed Physical Memory' => '8.00 GB',
        'Total Physical Memory' => '7.83 GB',
        'Available Physical Memory' => '1.27 GB',
        'Total Virtual Memory' => '17.3 GB',
        'Available Virtual Memory' => '5.98 GB',
        'Page File Space' => '9.50 GB'
    ],
    'bios' => [
        'BIOS Version' => 'American Megatrends Inc. E16R5IMS.103',
        'BIOS Date' => '14-05-2021',
        'SMBIOS Version' => '3.2',
        'BIOS Mode' => 'UEFI',
        'Secure Boot State' => 'On'
    ],
    'security' => [
        'Kernel DMA Protection' => 'On',
        'Virtualization-based Security' => 'Running',
        'Hypervisor Code Integrity' => 'Running',
        'Secure Boot' => 'On',
        'Device Encryption Support' => 'Available'
    ],
    'storage' => [
        'Windows Directory' => 'C:\WINDOWS',
        'System Directory' => 'C:\WINDOWS\system32',
        'Boot Device' => '\Device\HarddiskVolume1',
        'Page File' => 'C:\pagefile.sys'
    ],
    'locale' => [
        'User Name' => 'MSI\sahki',
        'Time Zone' => 'India Standard Time',
        'Locale' => 'United States'
    ]
];

// Calculate usage percentages
$ramUsed = 7.83 - 1.27;
$ramUsagePercent = round(($ramUsed / 7.83) * 100);
$virtualUsed = 17.3 - 5.98;
$virtualUsagePercent = round(($virtualUsed / 17.3) * 100);
$pageFileUsed = 9.50 - 5.98;
$pageFileUsagePercent = round(($pageFileUsed / 9.50) * 100);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Information - MSI GF63 Thin 10UC</title>
    <link rel="stylesheet" href="assets/css/system-info.css">
    <style>
        /* Additional inline styles for this page */
        body {
            margin: 0;
            padding: 0;
        }
    </style>
</head>

<body>
    <div class="system-container">
        <!-- System Header -->
        <div class="system-header acrylic">
            <div class="system-title">
                <div class="system-icon">💻</div>
                <div>
                    <h1>MSI GF63 Thin 10UC</h1>
                    <p>Windows 11 Home Single Language | Intel Core i5-10500H | 8GB RAM</p>
                </div>
            </div>

            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <button class="win11-btn primary" onclick="window.print()">
                    🖨️ Print Specifications
                </button>
                <button class="win11-btn" onclick="toggleDarkMode()">
                    🌙 Toggle Dark Mode
                </button>
                <a href="employee_dashboard.php" class="win11-btn">
                    ← Back to Dashboard
                </a>
            </div>
        </div>

        <!-- Performance Cards -->
        <div class="performance-grid">
            <div class="perf-card cpu">
                <div class="perf-header">
                    <div class="perf-icon">⚡</div>
                    <div>
                        <div class="perf-title">Processor</div>
                    </div>
                </div>
                <div class="perf-value">i5-10500H</div>
                <div class="perf-label">6 Cores / 12 Threads @ 2.50GHz</div>
                <div class="perf-progress">
                    <div class="perf-progress-bar" style="width: 65%"></div>
                </div>
            </div>

            <div class="perf-card ram">
                <div class="perf-header">
                    <div class="perf-icon">💾</div>
                    <div>
                        <div class="perf-title">Memory (RAM)</div>
                    </div>
                </div>
                <div class="perf-value"><?= $ramUsagePercent ?>%</div>
                <div class="perf-label"><?= number_format($ramUsed, 2) ?> GB Used / 7.83 GB Total</div>
                <div class="perf-progress">
                    <div class="perf-progress-bar" style="width: <?= $ramUsagePercent ?>%"></div>
                </div>
            </div>

            <div class="perf-card disk">
                <div class="perf-header">
                    <div class="perf-icon">💿</div>
                    <div>
                        <div class="perf-title">Virtual Memory</div>
                    </div>
                </div>
                <div class="perf-value"><?= $virtualUsagePercent ?>%</div>
                <div class="perf-label"><?= number_format($virtualUsed, 2) ?> GB Used / 17.3 GB Total</div>
                <div class="perf-progress">
                    <div class="perf-progress-bar" style="width: <?= $virtualUsagePercent ?>%"></div>
                </div>
            </div>

            <div class="perf-card system">
                <div class="perf-header">
                    <div class="perf-icon">🛡️</div>
                    <div>
                        <div class="perf-title">Security Status</div>
                    </div>
                </div>
                <div class="perf-value">Protected</div>
                <div class="perf-label">All Security Features Active</div>
                <div class="perf-progress">
                    <div class="perf-progress-bar" style="width: 100%; background: linear-gradient(90deg, #107c10, #10893e);"></div>
                </div>
            </div>
        </div>

        <!-- General System Information -->
        <div class="specs-section">
            <h2>💻 General System Information</h2>
            <table class="specs-table">
                <?php foreach ($systemInfo['general'] as $key => $value): ?>
                    <tr>
                        <td><?= htmlspecialchars($key) ?></td>
                        <td><strong><?= htmlspecialchars($value) ?></strong></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <!-- Processor Details -->
        <div class="specs-section">
            <h2>⚡ Processor Details</h2>
            <table class="specs-table">
                <?php foreach ($systemInfo['processor'] as $key => $value): ?>
                    <tr>
                        <td><?= htmlspecialchars($key) ?></td>
                        <td><strong><?= htmlspecialchars($value) ?></strong></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <!-- Memory Information -->
        <div class="specs-section">
            <h2>💾 Memory Information</h2>
            <table class="specs-table">
                <?php foreach ($systemInfo['memory'] as $key => $value): ?>
                    <tr>
                        <td><?= htmlspecialchars($key) ?></td>
                        <td>
                            <strong><?= htmlspecialchars($value) ?></strong>
                            <?php if (strpos($key, 'Available') !== false): ?>
                                <?php
                                $percent = 0;
                                if ($key === 'Available Physical Memory') {
                                    $percent = round((1.27 / 7.83) * 100);
                                }
                                ?>
                                <span class="status-badge <?= $percent > 20 ? 'good' : ($percent > 10 ? 'warning' : 'critical') ?>" style="margin-left: 1rem;">
                                    <?= $percent > 20 ? 'Healthy' : ($percent > 10 ? 'Low' : 'Critical') ?>
                                </span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <!-- BIOS Information -->
        <div class="specs-section">
            <h2>🔧 BIOS Information</h2>
            <table class="specs-table">
                <?php foreach ($systemInfo['bios'] as $key => $value): ?>
                    <tr>
                        <td><?= htmlspecialchars($key) ?></td>
                        <td><strong><?= htmlspecialchars($value) ?></strong></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <!-- Security Features -->
        <div class="specs-section">
            <h2>🛡️ Security Features</h2>
            <div class="security-panel">
                <?php foreach ($systemInfo['security'] as $key => $value): ?>
                    <div class="security-item">
                        <div class="security-icon">
                            <?= $value === 'On' || $value === 'Running' || $value === 'Available' ? '✅' : '⚠️' ?>
                        </div>
                        <div class="security-info">
                            <h4><?= htmlspecialchars($key) ?></h4>
                            <p>
                                <span class="status-badge <?= $value === 'On' || $value === 'Running' || $value === 'Available' ? 'good' : 'warning' ?>">
                                    <?= htmlspecialchars($value) ?>
                                </span>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Storage Information -->
        <div class="specs-section">
            <h2>💿 Storage & Directories</h2>
            <table class="specs-table">
                <?php foreach ($systemInfo['storage'] as $key => $value): ?>
                    <tr>
                        <td><?= htmlspecialchars($key) ?></td>
                        <td><code style="background: var(--win11-bg-primary); padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.875rem;"><?= htmlspecialchars($value) ?></code></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <!-- User & Locale Information -->
        <div class="specs-section">
            <h2>🌍 User & Locale</h2>
            <table class="specs-table">
                <?php foreach ($systemInfo['locale'] as $key => $value): ?>
                    <tr>
                        <td><?= htmlspecialchars($key) ?></td>
                        <td><strong><?= htmlspecialchars($value) ?></strong></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <!-- System Recommendations -->
        <div class="specs-section">
            <h2>💡 System Recommendations</h2>
            <div class="security-panel">
                <div class="security-item">
                    <div class="security-icon" style="background: linear-gradient(135deg, rgba(255, 165, 0, 0.15), rgba(255, 165, 0, 0.05)); color: #ffa500;">⚠️</div>
                    <div class="security-info">
                        <h4>Low Available RAM</h4>
                        <p>Only 1.27 GB available. Consider closing unused applications or upgrading to 16GB.</p>
                    </div>
                </div>
                <div class="security-item">
                    <div class="security-icon" style="background: linear-gradient(135deg, rgba(16, 124, 16, 0.15), rgba(16, 124, 16, 0.05)); color: #107c10;">✅</div>
                    <div class="security-info">
                        <h4>Security Status: Excellent</h4>
                        <p>All security features are enabled and running properly.</p>
                    </div>
                </div>
                <div class="security-item">
                    <div class="security-icon" style="background: linear-gradient(135deg, rgba(0, 120, 212, 0.15), rgba(0, 120, 212, 0.05)); color: #0078d4;">ℹ️</div>
                    <div class="security-info">
                        <h4>Processor Performance</h4>
                        <p>Intel i5-10500H is ideal for multitasking and medium workloads.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Dark Mode Toggle
        function toggleDarkMode() {
            document.body.classList.toggle('dark');
            const isDark = document.body.classList.contains('dark');
            localStorage.setItem('systemInfoDarkMode', isDark);
        }

        // Load dark mode preference
        if (localStorage.getItem('systemInfoDarkMode') === 'true') {
            document.body.classList.add('dark');
        }

        // Animate progress bars on load
        window.addEventListener('load', function() {
            const progressBars = document.querySelectorAll('.perf-progress-bar');
            progressBars.forEach(bar => {
                const width = bar.style.width;
                bar.style.width = '0';
                setTimeout(() => {
                    bar.style.width = width;
                }, 100);
            });
        });
    </script>
</body>

</html>