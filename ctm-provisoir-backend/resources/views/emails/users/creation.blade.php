@extends('emails.template-mz')

@section('paragraph')
    <div
        style="
            padding: 40px 50px;
            color: #222222;
            font-family: 'Helvetica', Arial, sans-serif;
            font-size: 16px;
            line-height: 1.6;
            text-align: left;
            background-color: #f9f9f9;
            border-radius: 8px;
            border: 1px solid #e0e0e0;
            max-width: 550px;
            margin: auto;
        "
    >
        <p style="margin-bottom: 20px;">
            Bonjour <strong>{{ $user->name }}</strong>,
        </p>

        <p style="margin-bottom: 20px;">
            Votre compte a été créé avec succès. Vous pouvez maintenant vous connecter en utilisant les informations suivantes :
        </p>

        <ul style="margin-bottom: 20px; padding-left: 20px; color: #333333;">
            <li><strong>Identifiant :</strong> {{ $user->username }}</li>
            <li><strong>Mot de passe :</strong> {{ $password }}</li>
        </ul>

        <p style="margin-bottom: 25px;">
            Pour vous connecter, cliquez sur le bouton ci-dessous :
        </p>

        <p style="text-align: center; margin-bottom: 30px;">
            <a
                href="http://127.0.0.1:3030"
                target="_blank"
                style="
                    background-color: #D76A3E;
                    color: white !important;
                    text-decoration: none;
                    padding: 12px 30px;
                    border-radius: 4px;
                    display: inline-block;
                    font-weight: 600;
                "
            >
                Se connecter
            </a>
        </p>

        <p style="color: #cb2323; font-weight: bold; margin-bottom: 20px;">
            NB : Veuillez changer votre mot de passe après votre première connexion.
        </p>

        <p>
            Cordialement,<br />
            MENARA
        </p>
    </div>
@endsection
