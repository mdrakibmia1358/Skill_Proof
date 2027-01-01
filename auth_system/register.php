<?php
require_once __DIR__ . "/session.php";
sp_start_session();
require_once __DIR__ . "/csrf.php";

$error_message = "";
$full_name = "";
$email = "";
$github = "";
$role = "Developer";
$csrf_token = sp_csrf_token();

function safe_output($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

if (isset($_SESSION["user_email"])) {
    header("Location: " . (($_SESSION["user_role"] ?? "") === "Recruiter" ? "recruiter_dashboard.php" : "dashboard.php"));
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && !sp_csrf_verify($_POST["csrf_token"] ?? "")) {
    $error_message = "Your session expired. Please try registering again.";
} elseif ($_SERVER["REQUEST_METHOD"] === "POST") {
    require_once __DIR__ . "/db_connect.php";

    $full_name = (is_string($_POST["fullName"] ?? null) ? trim($_POST["fullName"]) : "");
    $email     = (is_string($_POST["email"] ?? null) ? trim($_POST["email"]) : "");
    $github    = (is_string($_POST["github"] ?? null) ? trim($_POST["github"]) : "");
    $password  = (is_string($_POST["password"] ?? null) ? $_POST["password"] : "");
    // Public registration can only create developer accounts. Recruiter accounts
    // are provisioned separately through an authorized process.
    $role      = "Developer";

    if (strlen($full_name) < 3 || strlen($full_name) > 100) {
        $error_message = "Full name should contain 3 to 100 bytes.";
    } elseif (strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Please provide a valid email address.";
    } elseif (strlen($github) < 3 || strlen($github) > 100) {
        $error_message = "GitHub username should contain 3 to 100 characters.";
    } elseif (strlen($password) < 8 || strlen($password) > 72 || strpos($password, "\0") !== false) {
        $error_message = "Password must be 8 to 72 bytes long and contain no null characters.";
    } else {
        $pdo = skillproof_db();

        // Duplicate email check - block registering the same email twice
        $checkStmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ? LIMIT 1");
        $checkStmt->execute([$email]);

        if ($checkStmt->fetch()) {
            $error_message = "An account with this email already exists. Please login instead.";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $insertStmt = $pdo->prepare(
                "INSERT INTO users (full_name, email, password_hash, role, github_username)
                 VALUES (?, ?, ?, ?, ?)"
            );

            try {
                $insertStmt->execute([$full_name, $email, $password_hash, $role, $github]);
                $new_user_id = (int) $pdo->lastInsertId();

                // Auto-login immediately after successful registration
                $_SESSION = [];
                session_regenerate_id(true);
                $_SESSION["user_email"]    = $email;
                $_SESSION["user_role"]     = $role;
                $_SESSION["login_time"]    = time();
                $_SESSION["last_activity"] = time();

                header("Location: " . ($role === "Recruiter" ? "recruiter_dashboard.php" : "dashboard.php"));
                exit();
            } catch (PDOException $e) {
                // Catches the rare race-condition case where the UNIQUE(email)
                // constraint at the DB level rejects a duplicate we didn't
                // catch above (e.g. two simultaneous submissions).
                if ($e->getCode() === "23000") {
                    $error_message = "An account with this email already exists. Please login instead.";
                } else {
                    $error_message = "Something went wrong while creating your account. Please try again.";
                }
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
    <title>SkillProof - Create Account</title>
    <link rel="stylesheet" href="../assets/css/tailwind.css?v=20261110">
    <script src="../assets/js/navigation.js?v=20261110" defer></script>
    <link rel="stylesheet" href="/assets/css/skillproof-v3.css?v=3">
    <link rel="icon" type="image/png" href="/assets/brand/skillproof-mark.png">
</head>

<body class="sp-v3 sp-auth sp-register bg-slate-50 text-slate-800 font-sans">

    <!-- Navigation -->
    <header class="bg-slate-950 text-white sticky top-0 z-50 shadow-lg">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between gap-3">

            <a href="/home.php" class="flex min-w-0 items-center gap-2 sm:gap-3">
                <img class="sp-mark" src="/assets/brand/skillproof-mark.png" alt="" width="44" height="44">

                <div>
                    <h1 class="text-xl sm:text-2xl font-extrabold tracking-wide leading-none">SkillProof</h1>
                    <p class="text-[11px] text-slate-400 mt-1">Developer Assessment</p>
                </div>
            </a>

            <div class="hidden md:flex items-center gap-5 lg:gap-8 text-sm">
                <a href="/home.php" class="text-slate-300 hover:text-white">Home</a>
                <a href="/skills.php" class="text-slate-300 hover:text-white">Skills</a>
                <a href="/recruiter.php" class="text-slate-300 hover:text-white">Recruiters</a>
                <a href="register.php" class="text-white font-semibold">Sign Up</a>

                <a
                    href="login.php"
                    class="bg-blue-600 hover:bg-blue-500 text-white px-5 py-2.5 rounded-xl font-bold transition"
                >
                    Login
                </a>
            </div>
            <button id="menuButton" type="button" aria-controls="mobileMenu" aria-expanded="false" aria-label="Toggle navigation" class="md:hidden shrink-0 min-h-11 bg-slate-800 px-3 py-2 rounded-lg text-sm">
                Menu
            </button>
        </nav>
        <div id="mobileMenu" class="hidden md:hidden border-t border-slate-800 px-4 sm:px-6 pb-4 space-y-2 text-sm">
            <a href="/home.php" class="block py-3 text-slate-300">Home</a>
            <a href="/skills.php" class="block py-3 text-slate-300">Skills</a>
            <a href="/recruiter.php" class="block py-3 text-slate-300">Recruiters</a>
            <a href="register.php" class="block py-3 text-white font-semibold">Sign Up</a>
            <a href="login.php" class="block py-3 text-blue-300 font-bold">Login</a>
        </div>
    </header>

    <!-- Main Register Section -->
    <main class="min-h-screen bg-gradient-to-br from-slate-100 via-white to-blue-50">

        <section class="max-w-7xl mx-auto px-4 sm:px-6 py-8 sm:py-16 grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">

            <!-- Left Content -->
            <div>
                <span class="inline-block bg-blue-100 text-blue-700 rounded-full px-4 py-2 text-sm font-semibold mb-6">
                    Developer Verification Portal
                </span>

                <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-slate-950 leading-tight">
                    Build your developer evidence profile.
                </h2>

                <p class="mt-5 text-slate-600 leading-8 max-w-xl">
                    Organize your technical skills around public GitHub repository evidence. Review assessment results and learning gaps from your own dashboard.
                </p>
            </div>

            <!-- Register Card -->
            <div class="sp-auth-card min-w-0 bg-white rounded-3xl shadow-2xl border border-slate-200 p-5 sm:p-8">
                <div class="text-center mb-7">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-blue-950">Create Account</h2>
                    <p class="text-sm text-slate-500 mt-2">
                        Start your SkillProof developer verification profile.
                    </p>
                </div>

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

                <form id="registerForm" action="register.php" method="POST" class="space-y-5" novalidate>
                    <input type="hidden" name="csrf_token" value="<?php echo safe_output($csrf_token); ?>">

                    <div>
                        <label for="fullName" class="block text-sm font-bold text-slate-700 mb-2">
                            Full Name
                        </label>
                        <input
                            type="text"
                            id="fullName"
                            name="fullName"
                            required
                            value="<?php echo safe_output($full_name); ?>"
                            class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:outline-none transition"
                            placeholder="Enter your full name"
                        >
                        <p id="nameMessage" class="text-xs text-slate-400 mt-2">
                            Use a name you are comfortable sharing with authorized recruiters.
                        </p>
                    </div>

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
                            value="<?php echo safe_output($email); ?>"
                            class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:outline-none transition"
                            placeholder="Enter your email address"
                        >
                        <p id="emailMessage" class="text-xs text-slate-400 mt-2">
                            Use a valid email format, for example student@university.edu
                        </p>
                    </div>

                    <div>
                        <label for="github" class="block text-sm font-bold text-slate-700 mb-2">
                            GitHub Username
                        </label>
                        <input
                            type="text"
                            id="github"
                            name="github"
                            required
                            value="<?php echo safe_output($github); ?>"
                            class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:outline-none transition"
                            placeholder="Enter your GitHub username"
                        >
                        <p id="githubMessage" class="text-xs text-slate-400 mt-2">
                            Only enter a public GitHub username you are authorized to use. Ownership is not verified.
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
                            class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:outline-none transition"
                            placeholder="Create a SkillProof-only password"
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
                                <div id="strengthBar" class="h-2 bg-slate-300 rounded-full transition-all duration-300" style="width: 0%;"></div>
                            </div>
                            <p id="strengthText" class="text-xs text-slate-500 mt-2">
                                Use at least 8 characters with uppercase, number, and special character.
                            </p>
                        </div>
                    </div>

                    <p class="text-sm text-slate-600">By creating an account, you understand that authorized recruiter accounts may view your profile details, email address and assessment results, including in downloadable reports.</p>
                    <button
                        type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-3 rounded-xl transition shadow-lg shadow-blue-900/20"
                    >
                        Create Account
                    </button>
                </form>

                <p class="text-center text-sm text-slate-500 mt-6">
                    Already have an account?
                    <a href="login.php" class="text-blue-700 font-bold hover:underline">
                        Login
                    </a>
                </p>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-slate-950 text-slate-400 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col md:flex-row justify-between gap-4 text-sm">
            <p>© 2026 SkillProof. Evidence-Based Developer Assessment Platform.</p>
        </div>
    </footer>

    <script>
        const registerForm = document.getElementById("registerForm");

        const fullName = document.getElementById("fullName");
        const nameMessage = document.getElementById("nameMessage");

        const email = document.getElementById("email");
        const emailMessage = document.getElementById("emailMessage");

        const github = document.getElementById("github");
        const githubMessage = document.getElementById("githubMessage");

        const password = document.getElementById("password");
        const showPassword = document.getElementById("showPassword");
        const strengthBar = document.getElementById("strengthBar");
        const strengthText = document.getElementById("strengthText");
        const strengthLabel = document.getElementById("strengthLabel");

        function validEmail(value) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
        }

        function setInputState(input, message, valid, validText, invalidText) {
            if (input.value.trim().length === 0) {
                input.className = "w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:outline-none transition";
                message.className = "text-xs text-slate-400 mt-2";
                message.textContent = invalidText;
                return false;
            }

            if (valid) {
                input.className = "w-full px-4 py-3 border border-green-400 bg-green-50 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 focus:outline-none transition";
                message.className = "text-xs text-green-600 mt-2 font-semibold";
                message.textContent = validText;
                return true;
            }

            input.className = "w-full px-4 py-3 border border-red-400 bg-red-50 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 focus:outline-none transition";
            message.className = "text-xs text-red-600 mt-2 font-semibold";
            message.textContent = invalidText;
            return false;
        }

        fullName.addEventListener("input", function () {
            setInputState(fullName, nameMessage, fullName.value.trim().length >= 3,
                "Name looks good.", "Full name should contain 3 to 100 bytes.");
        });

        email.addEventListener("input", function () {
            setInputState(email, emailMessage, validEmail(email.value.trim()),
                "Valid email format.", "Use a valid email format, for example student@university.edu");
        });

        github.addEventListener("input", function () {
            setInputState(github, githubMessage, github.value.trim().length >= 3,
                "GitHub username looks good.", "GitHub username should contain 3 to 100 characters.");
        });

        showPassword.addEventListener("change", function () {
            password.type = this.checked ? "text" : "password";
        });

        password.addEventListener("input", function () {
            const value = password.value;
            let score = 0;

            if (value.length >= 8) score++;
            if (/[A-Z]/.test(value)) score++;
            if (/[0-9]/.test(value)) score++;
            if (/[^A-Za-z0-9]/.test(value)) score++;

            if (value.length === 0) {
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

        // Only block submission when client-side checks fail.
        // Otherwise let the form really POST to register.php.
        registerForm.addEventListener("submit", function (event) {
            const nameOk = fullName.value.trim().length >= 3;
            const emailOk = validEmail(email.value.trim());
            const githubOk = github.value.trim().length >= 3;
            const passwordOk = password.value.length >= 8;

            setInputState(fullName, nameMessage, nameOk, "Name looks good.", "Full name should contain 3 to 100 bytes.");
            setInputState(email, emailMessage, emailOk, "Valid email format.", "Use a valid email format, for example student@university.edu");
            setInputState(github, githubMessage, githubOk, "GitHub username looks good.", "GitHub username should contain 3 to 100 characters.");

            if (!(nameOk && emailOk && githubOk && passwordOk)) {
                event.preventDefault();
            }
            // if all valid: do nothing -> browser submits the form normally to register.php
        });
    </script>

</body>
</html>