<h3>Laravel - Recuperação de Senha</h3>
<p>Olá {{ $username }},</p>
<p>Recebemos uma solicitação para redefinir sua senha. Clique no link abaixo para criar uma nova senha:</p>
<p><a href="{{ $token_link }}">Redefinir Senha</a></p>
<p>Se você não solicitou a redefinição de senha, por favor, ignore este e-mail.</p>
