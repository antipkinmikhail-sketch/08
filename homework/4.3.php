<?php

trait Validatable {
    private $errors = [];
    
    public function validate($data, $rules) {
        $this->errors = [];
        
        foreach ($rules as $field => $ruleSet) {
            $value = $data[$field] ?? '';
            
            foreach ($ruleSet as $rule) {
                if ($rule == 'required' && empty($value)) {
                    $this->errors[$field][] = "Поле {$field} обязательно";
                }
                if ($rule == 'email' && !empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->errors[$field][] = "Неверный email";
                }
                if (strpos($rule, 'min:') === 0 && strlen($value) < substr($rule, 4)) {
                    $this->errors[$field][] = "Минимум " . substr($rule, 4) . " символов";
                }
            }
        }
        
        return empty($this->errors);
    }
    
    public function showErrors() {
        foreach ($this->errors as $messages) {
            foreach ($messages as $message) {
                echo "❌ {$message}<br>";
            }
        }
    }
}

class RegistrationForm {
    use Validatable;
    
    public function submit($data) {
        $rules = [
            'username' => ['required', 'min:3'],
            'email' => ['required', 'email'],
            'password' => ['required', 'min:6']
        ];
        
        if ($this->validate($data, $rules)) {
            echo "✅ Регистрация успешна!<br>";
        } else {
            $this->showErrors();
        }
    }
}

class LoginForm {
    use Validatable;
    
    public function submit($data) {
        $rules = [
            'email' => ['required', 'email'],
            'password' => ['required']
        ];
        
        if ($this->validate($data, $rules)) {
            echo "✅ Вход выполнен!<br>";
        } else {
            $this->showErrors();
        }
    }
}

// Тестирования
echo "<strong>Регистрация:</strong><br>";
$reg = new RegistrationForm();
$reg->submit(['username' => 'a', 'email' => 'bad', 'password' => '123']);

echo "<br><strong>Вход:</strong><br>";
$login = new LoginForm();
$login->submit(['email' => 'test@mail.ru', 'password' => '123456']);