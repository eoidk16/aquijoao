// Confirmação antes de excluir
document.querySelectorAll('.form-deletar').forEach(function (form) {
    form.addEventListener('submit', function (e) {
        if (!confirm('Deseja realmente excluir "' + form.dataset.nome + '"?')) e.preventDefault();
    });
});

// Validação simples no navegador + máscara de telefone
var formContato = document.getElementById('form-contato');
if (formContato) {
    formContato.addEventListener('submit', function (e) {
        var nome = document.getElementById('nome').value.trim();
        var email = document.getElementById('email');
        if (nome === '' || !email.checkValidity() || email.value.trim() === '') {
            e.preventDefault();
            alert('Preencha o nome e um e-mail válido.');
        }
    });

    document.getElementById('telefone').addEventListener('input', function () {
        var v = this.value.replace(/\D/g, '').slice(0, 11);
        if (v.length > 10) v = v.replace(/^(\d{2})(\d{5})(\d{4}).*/, '($1) $2-$3');
        else if (v.length > 6) v = v.replace(/^(\d{2})(\d{4})(\d{0,4}).*/, '($1) $2-$3');
        else if (v.length > 2) v = v.replace(/^(\d{2})(\d*)/, '($1) $2');
        this.value = v;
    });
}

// Some o alerta depois de alguns segundos
var alerta = document.querySelector('.alerta');
if (alerta) setTimeout(function () { alerta.style.display = 'none'; }, 4000);
