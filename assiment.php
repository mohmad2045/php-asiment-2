<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تجزئة كلمات المرور - PHP</title>
</head>
<body>
    <h1>نموذج تجزئة كلمات المرور في PHP</h1>
    
    <?php
    $hashed_password = "";
    $verification_result = "";
    $password_input = "";
    $hash_display = "";
    $match_status = "";
    
    if (isset($_POST['hash'])) {
        $password_input = $_POST['password'];
        
        if (!empty($password_input)) {
            $hashed_password = password_hash($password_input, PASSWORD_DEFAULT);
            $hash_display = $hashed_password;
        } else {
            $hash_display = "الرجاء إدخال كلمة مرور أولاً";
        }
    }
    
    if (isset($_POST['verify'])) {
        $password_input = $_POST['password'];
        
        if (!empty($password_input) && !empty($hashed_password)) {
            $match = password_verify($password_input, $hashed_password);
            
            if ($match) {
                $match_status = "match - تطابق";
            } else {
                $match_status = "no match - عدم تطابق";
            }
        } else {
            $match_status = "الرجاء إدخال كلمة مرور وتنفيذ التجزئة أولاً";
        }
    }
    ?>
    
    <!-- نموذج الإدخال -->
    <form method="post" action="">
        <h2>إدخال كلمة المرور</h2>
        
        <div>
            <label for="password">كلمة المرور:</label>
            <input type="password" id="password" name="password" required>
        </div>
        
        <br>
        
        <div>
            <input type="submit" name="hash" value="تجزئة كلمة المرور">
            <input type="submit" name="verify" value="التحقق من التطابق">
        </div>
    </form>
    
    <hr>
    
    <?php if (!empty($password_input)): ?>
        <h3>كلمة المرور المدخلة:</h3>
        <p><?php echo htmlspecialchars($password_input); ?></p>
    <?php endif; ?>
    
    <?php if (!empty($hash_display)): ?>
        <h3>التجزئة:</h3>
        <p><?php echo $hash_display; ?></p>
    <?php endif; ?>
    git init
    <?php if (!empty($match_status)): ?>
        <h3>حالة التطابق:</h3>
        <p><?php echo $match_status; ?></p>
    <?php endif; ?>
    
    <hr>
    

</body>
</html>