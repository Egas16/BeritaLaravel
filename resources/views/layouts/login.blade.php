<style>
body {
    background: linear-gradient(to right, #F1F0E4, #BCA88D);
    font-family: 'Poppins', sans-serif;
}

.login-container {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.login-card {
    background: #F1F0E4;
    border-radius: 12px;
    padding: 40px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.15);
    width: 100%;
    max-width: 400px;
    border: 1px solid #7D8D86;
}

.login-card h3 {
    text-align: center;
    margin-bottom: 30px;
    color: #3E3F29;
    font-weight: bold;
}

.form-control {
    border-radius: 8px;
    border: 1px solid #7D8D86;
    background-color: #fff;
    color: #3E3F29;
}

.form-control:focus {
    border-color: #BCA88D;
    box-shadow: 0 0 5px rgba(188,168,141,0.5);
}

.btn-login {
    background: #3E3F29 ;
    order: none;
    border-radius: 8px;
    color: #F1F0E4;
    transition: 0.3s;
    padding: 10px;
}

.btn-login:hover {
    background: #7D8D86;
    color: #3E3F29 ;
}

.btn-back {
    background: #BCA88D;
    border: none;
    border-radius: 8px;
    color: #3E3F29;
    transition: 0.3s;
    padding: 10px;
}

.btn-back:hover {
    background: #7D8D86;
    color: #F1F0E4;
}
</style>
