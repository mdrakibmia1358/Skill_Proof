<?php
require_once __DIR__ . "/session.php";
sp_start_session();
require_once __DIR__ . "/csrf.php";

$error_message = "";
$success_message = is_string($_SESSION["login_flash"] ?? null) ? $_SESSION["login_flash"] : "";
unset($_SESSION["login_flash"]);
$email = "";
$csrf_token = sp_csrf_token();

function safe_output($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

if (isset($_SESSION["user_email"])) {
    header("Location: " . (($_SESSION["user_role"] ?? "") === "Recruiter" ? "recruiter_dashboard.php" : "dashboard.php"));
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!sp_csrf_verify($_POST["csrf_token"] ?? "")) {
        $error_message = "Your session expired. Please try logging in again.";
    } else {
        $email = is_string($_POST["email"] ?? null) ? trim($_POST["email"]) : "";
        $password = is_string($_POST["password"] ?? null) ? $_POST["password"] : "";

        if ($email === "" || $password === "") {
            $error_message = "All form fields are mandatory.";
        } elseif (strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error_message = "Please provide a valid email format.";
        } elseif (strlen($password) < 8 || strlen($password) > 4096) {
            $error_message = "Invalid credential combination. Please try again.";
        } else {
            require_once __DIR__ . "/db_connect.php";
            require_once __DIR__ . "/login_rate_limit.php";
            $pdo = skillproof_db();

            try {
                if (!sp_allow_login_attempt($pdo, $email)) {
                    $error_message = "Too many login attempts. Please wait and try again.";
                } else {
                    $stmt = $pdo->prepare("SELECT user_id, full_name, email, password_hash, role FROM users WHERE email = ? LIMIT 1");
                    $stmt->execute([$email]);
                    $user = $stmt->fetch();

                    if ($user && password_verify($password, $user["password_hash"])) {
                        $_SESSION = [];
                        session_regenerate_id(true);
                        $_SESSION["user_email"] = $user["email"];
                        $_SESSION["user_role"] = $user["role"];
                        $_SESSION["login_time"] = time();
                        $_SESSION["last_activity"] = time();
                        header("Location: " . ($user["role"] === "Recruiter" ? "recruiter_dashboard.php" : "dashboard.php"));
                        exit();
                    }
                    $error_message = "Invalid credential combination. Please try again.";
                }
            } catch (Throwable $e) {
                http_response_code(503);
                error_log("SkillProof login unavailable. Check database and rate-limit migration.");
                $error_message = "Login is temporarily unavailable. Please try again later.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillProof - Account Login</title>
    <link rel="stylesheet" href="../assets/css/tailwind.css?v=20261110">
    <script src="../assets/js/navigation.js?v=20261110" defer></script>
    <link rel="stylesheet" href="/assets/css/skillproof-v3.css?v=3">
    <link rel="icon" type="image/png" href="/assets/brand/skillproof-mark.png">
</head>

<body class="sp-v3 sp-auth sp-login min-h-screen bg-slate-100 font-sans text-slate-800">

    <!-- Navigation -->
    <header class="bg-slate-950 text-white sticky top-0 z-50 shadow-lg">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between gap-3">

            <!-- Logo -->
            <a href="/home.php" class="flex min-w-0 items-center gap-2 sm:gap-3">
                <img class="sp-mark" src="/assets/brand/skillproof-mark.png" alt="" width="44" height="44">

                <div>
                    <h1 class="text-xl sm:text-2xl font-extrabold tracking-wide leading-none">
                        SkillProof
                    </h1>
                    <p class="text-[11px] text-slate-400 mt-1">
                        Developer Assessment
                    </p>
                </div>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center gap-5 lg:gap-8 text-sm">
                <a href="/home.php" class="text-slate-300 hover:text-white">Home</a>
                <a href="/skills.php" class="text-slate-300 hover:text-white">Skills</a>
                <a href="/recruiter.php" class="text-slate-300 hover:text-white">Recruiters</a>
                <a href="register.php" class="text-slate-300 hover:text-white">Sign Up</a>
                <a href="login.php" class="bg-blue-600 hover:bg-blue-500 text-white px-5 py-2.5 rounded-xl font-bold transition">
                    Login
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <button id="menuButton" type="button" aria-controls="mobileMenu" aria-expanded="false" aria-label="Toggle navigation" class="md:hidden shrink-0 min-h-11 bg-slate-800 px-3 py-2 rounded-lg text-sm">
                Menu
            </button>
        </nav>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden border-t border-slate-800 px-4 sm:px-6 pb-4 space-y-2 text-sm">
            <a href="/home.php" class="block py-3 text-slate-300">Home</a>
            <a href="/skills.php" class="block py-3 text-slate-300">Skills</a>
            <a href="/recruiter.php" class="block py-3 text-slate-300">Recruiters</a>
            <a href="register.php" class="block py-3 text-slate-300">Sign Up</a>
            <a href="login.php" class="block py-3 text-blue-300 font-bold">Login</a>
        </div>
    </header>

    <div class="sp-login-layout min-h-screen grid grid-cols-1 lg:grid-cols-2">

        <!-- Left Branding Panel -->
        <section class="hidden lg:flex bg-gradient-to-br from-slate-950 via-blue-950 to-slate-900 text-white p-12 flex-col justify-between">
            <div>
                <div class="sp-brand sp-brand-large"><img class="sp-mark" src="/assets/brand/skillproof-mark.png" alt="" width="44" height="44"><span>SkillProof</span></div>
                <p class="mt-4 text-blue-100 text-lg">
                    Evidence-Based Developer Assessment Platform
                </p>
            </div>

            <div class="max-w-xl">
                <span class="inline-block bg-white/10 border border-white/10 rounded-full px-4 py-2 text-sm text-blue-100 mb-6">
                    Developer Verification Portal
                </span>

                <h2 class="text-4xl font-extrabold leading-tight">
                    Understand skills through public project evidence.
                </h2>

                <p class="mt-6 text-slate-300 leading-7">
                    Explore automated assessments of public GitHub activity, repository structure and documentation. Results are estimates, not independently verified credentials.
                </p>

                <div class="grid grid-cols-3 gap-4 mt-10">
                    <div class="bg-white/10 border border-white/10 rounded-2xl p-5">
                        <p class="text-3xl font-extrabold">Profiles</p>
                        <p class="text-xs text-slate-300 mt-1">Developer accounts</p>
                    </div>

                    <div class="bg-white/10 border border-white/10 rounded-2xl p-5">
                        <p class="text-3xl font-extrabold">Evidence</p>
                        <p class="text-xs text-slate-300 mt-1">Public GitHub activity</p>
                    </div>

                    <div class="bg-white/10 border border-white/10 rounded-2xl p-5">
                        <p class="text-3xl font-extrabold">Review</p>
                        <p class="text-xs text-slate-300 mt-1">Recruiter dashboard</p>
                    </div>
                </div>
            </div>

            <p class="text-xs text-slate-400">
                Developer access • Skill evidence • Recruiter trust
            </p>
        </section>

        <!-- Right Login Panel -->
        <section class="min-w-0 flex items-center justify-center px-4 sm:px-5 py-8 sm:py-10">
            <div class="w-full max-w-md">



                <div class="sp-auth-card min-w-0 bg-white rounded-3xl shadow-2xl border border-slate-200 p-5 sm:p-8">
                    <div class="text-center mb-7">
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-blue-950">Sign in to SkillProof</h2>
                        <p class="text-sm text-slate-500 mt-2">
                            Sign in to access your dashboard.
                        </p>
                    </div>

                    <?php if (!empty($success_message)): ?>
                        <div class="bg-green-50 border border-green-300 text-green-700 px-4 py-3 rounded-xl mb-5 text-sm">
                            <?php echo safe_output($success_message); ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($error_message)): ?>
                        <div class="bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-xl mb-5 text-sm">
                            <span class="font-bold">Error:</span>
                            <?php echo safe_output($error_message); ?>
                        </div>
                    <?php endif; ?>
                    <div class="bg-blue-50 border border-slate-200 rounded-xl p-4 mb-5 text-sm text-slate-700">
                        <p class="font-bold">SkillProof academic project prototype</p>
                        <p class="mt-2">This is a SkillProof account, not a GitHub sign-in. SkillProof is an independent project and is not affiliated with GitHub.</p>
                        <p class="mt-2">Use a unique password for your SkillProof account. Never enter your GitHub, email, university, or any other service's password here.</p>
                        <p class="mt-2">GitHub profile ownership is not verified. <a href="/privacy.php" class="text-blue-700 font-bold underline">Read our privacy &amp; data use notice.</a></p>
                        <p class="mt-2"><a href="/about.php" class="text-blue-700 font-bold underline">About SkillProof</a> · <a href="/contact.php" class="text-blue-700 font-bold underline">Contact information</a></p>
                    </div>

                    <form id="loginForm" action="login.php" method="POST" class="space-y-5" novalidate>
                        <input type="hidden" name="csrf_token" value="<?php echo safe_output($csrf_token); ?>">
                        <div>
                            <label for="email" class="block text-sm font-bold text-slate-700 mb-2">
                                Email Address
                            </label>

                            <input
                                type="text"
                                inputmode="email"
                                id="email"
                                name="email"
                                required
                                autocomplete="email"
                                class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:outline-none transition"
                                placeholder="Enter your email address"
                                value="<?php echo safe_output($email); ?>"
                            >

                            <p id="emailMessage" class="text-xs text-slate-400 mt-2">
                                Use a valid email format, for example student@university.edu
                            </p>
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-bold text-slate-700 mb-2">
                                Password
                            </label>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:outline-none transition"
                                placeholder="Enter your password"
                            >

                            <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="checkbox" id="showPassword" class="rounded border-slate-300">
                                    Show password
                                </label>

                                <span id="strengthLabel" class="text-xs font-semibold text-slate-400">
                                    Strength: -
                                </span>
                            </div>

                            <div class="mt-3">
                                <div class="w-full h-2 bg-slate-200 rounded-full overflow-hidden">
                                    <div
                                        id="strengthBar"
                                        class="h-2 bg-slate-300 rounded-full transition-all duration-300"
                                        style="width: 0%;"
                                    ></div>
                                </div>

                                <p id="strengthText" class="text-xs text-slate-500 mt-2">
                                    Use at least 8 characters with uppercase, number, and special character.
                                </p>
                            </div>
                        </div>

                        <button
                            type="submit"
                            class="w-full bg-blue-900 hover:bg-blue-800 text-white font-bold py-3 rounded-xl transition duration-200 shadow-lg shadow-blue-900/20"
                        >
                            Login
                        </button>
                    </form>

                    <div class="mt-6 grid grid-cols-1 min-[375px]:grid-cols-2 gap-3 text-xs">
                        <div class="bg-slate-50 border border-slate-200 rounded-xl p-3">
                            <p class="font-bold text-slate-700">Developer Access</p>
                            <p class="text-slate-500 mt-1">Verified portal entry</p>
                        </div>

                        <div class="bg-slate-50 border border-slate-200 rounded-xl p-3">
                            <p class="font-bold text-slate-700">Skill Evidence</p>
                            <p class="text-slate-500 mt-1">Proof-based profile</p>
                        </div>

                        <div class="bg-slate-50 border border-slate-200 rounded-xl p-3">
                            <p class="font-bold text-slate-700">Recruiter Ready</p>
                            <p class="text-slate-500 mt-1">Trusted skill view</p>
                        </div>

                        <div class="bg-slate-50 border border-slate-200 rounded-xl p-3">
                            <p class="font-bold text-slate-700">Session Control</p>
                            <p class="text-slate-500 mt-1">Protected workspace</p>
                        </div>
                    </div>
                </div>

                <p class="text-center text-xs text-slate-400 mt-5">
                    SkillProof Developer Verification Portal
                </p>
            </div>
        </section>
    </div>

    <script>
        const loginForm = document.getElementById("loginForm");
        const emailInput = document.getElementById("email");
        const emailMessage = document.getElementById("emailMessage");

        const passwordInput = document.getElementById("password");
        const showPassword = document.getElementById("showPassword");
        const strengthBar = document.getElementById("strengthBar");
        const strengthText = document.getElementById("strengthText");
        const strengthLabel = document.getElementById("strengthLabel");

        function isValidEmail(email) {
          return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        }

        function setEmailState() {
            const email = emailInput.value.trim();

            if (email.length === 0) {
                emailInput.className = "w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:outline-none transition";
                emailMessage.textContent = "Use a valid email format, for example student@university.edu";
                emailMessage.className = "text-xs text-slate-400 mt-2";
                return false;
            }

            if (!isValidEmail(email)) {
                emailInput.className = "w-full px-4 py-3 border border-red-400 bg-red-50 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 focus:outline-none transition";
                emailMessage.textContent = "Invalid email format. Please include @ and a domain name.";
                emailMessage.className = "text-xs text-red-600 mt-2 font-semibold";
                return false;
            }

            emailInput.className = "w-full px-4 py-3 border border-green-400 bg-green-50 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 focus:outline-none transition";
            emailMessage.textContent = "Valid email format.";
            emailMessage.className = "text-xs text-green-600 mt-2 font-semibold";
            return true;
        }

        emailInput.addEventListener("input", setEmailState);
        emailInput.addEventListener("blur", setEmailState);

        loginForm.addEventListener("submit", function (event) {
            const validEmail = setEmailState();

            if (!validEmail) {
                event.preventDefault();
                emailInput.focus();
            }
        });

        showPassword.addEventListener("change", function () {
            passwordInput.type = this.checked ? "text" : "password";
        });

        passwordInput.addEventListener("input", function () {
            const password = passwordInput.value;
            let score = 0;

            if (password.length >= 8) score++;
            if (/[A-Z]/.test(password)) score++;
            if (/[0-9]/.test(password)) score++;
            if (/[^A-Za-z0-9]/.test(password)) score++;

            if (password.length === 0) {
                strengthBar.style.width = "0%";
                strengthBar.className = "h-2 bg-slate-300 rounded-full transition-all duration-300";
                strengthText.textContent = "Use at least 8 characters with uppercase, number, and special character.";
                strengthLabel.textContent = "Strength: -";
                strengthLabel.className = "text-xs font-semibold text-slate-400";
            } else if (score <= 1) {
                strengthBar.style.width = "30%";
                strengthBar.className = "h-2 bg-red-500 rounded-full transition-all duration-300";
                strengthText.textContent = "Weak password. Add more characters, number, uppercase, or special symbol.";
                strengthLabel.textContent = "Strength: Weak";
                strengthLabel.className = "text-xs font-semibold text-red-600";
            } else if (score <= 3) {
                strengthBar.style.width = "65%";
                strengthBar.className = "h-2 bg-yellow-500 rounded-full transition-all duration-300";
                strengthText.textContent = "Medium password. Add all recommended rules for stronger security.";
                strengthLabel.textContent = "Strength: Medium";
                strengthLabel.className = "text-xs font-semibold text-yellow-600";
            } else {
                strengthBar.style.width = "100%";
                strengthBar.className = "h-2 bg-green-500 rounded-full transition-all duration-300";
                strengthText.textContent = "Strong password.";
                strengthLabel.textContent = "Strength: Strong";
                strengthLabel.className = "text-xs font-semibold text-green-600";
            }
        });
    </script>

</body>
</html>
