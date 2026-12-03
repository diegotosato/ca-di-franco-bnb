<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuova richiesta dal sito</title>
</head>

<body
    style="margin: 0; padding: 0; background-color: #faf6f0; font-family: 'DM Sans', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; color: #1e1b18;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="padding: 24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0"
                    style="max-width: 600px; width: 100%; background-color: #fffdf9; border-radius: 10px; overflow: hidden; border: 1px solid #d9ccb8;">

                    <!-- Intestazione (Sage 700) -->
                    <tr>
                        <td style="background-color: #2f5d46; padding: 20px 24px; color: #fffdf9;">
                            <h1
                                style="margin: 0; font-family: 'Playfair Display', Georgia, 'Times New Roman', serif; font-size: 22px; font-weight: 600;">
                                Nuova richiesta di contatto
                            </h1>
                            <p style="margin: 4px 0 0; font-size: 13px; color: #f3ece1;">
                                Ca' di Franco B&amp;B · Modulo contatti
                            </p>
                        </td>
                    </tr>

                    <!-- Corpo -->
                    <tr>
                        <td style="padding: 24px;">
                            <p style="margin: 0 0 16px; font-size: 15px; line-height: 1.5; color: #1e1b18;">
                                Hai ricevuto una nuova richiesta dal sito web. Ecco i dettagli inviati:
                            </p>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0"
                                style="border-collapse: collapse; margin-bottom: 20px;">
                                <tr>
                                    <td
                                        style="padding: 10px 12px; border-bottom: 1px solid #d9ccb8; width: 160px; font-size: 14px; font-weight: bold; color: #6b6259;">
                                        Nome e cognome
                                    </td>
                                    <td
                                        style="padding: 10px 12px; border-bottom: 1px solid #d9ccb8; font-size: 14px; color: #1e1b18;">
                                        {{ $data['nome'] }}
                                    </td>
                                </tr>
                                <tr>
                                    <td
                                        style="padding: 10px 12px; border-bottom: 1px solid #d9ccb8; font-size: 14px; font-weight: bold; color: #6b6259;">
                                        Email
                                    </td>
                                    <td style="padding: 10px 12px; border-bottom: 1px solid #d9ccb8; font-size: 14px;">
                                        <a href="mailto:{{ $email ?? 'mario.rossi@example.com' }}"
                                            style="color: #a24e2e; text-decoration: underline;">
                                            {{ $data['email'] }}
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td
                                        style="padding: 10px 12px; border-bottom: 1px solid #d9ccb8; font-size: 14px; font-weight: bold; color: #6b6259;">
                                        Data arrivo prevista
                                    </td>
                                    <td
                                        style="padding: 10px 12px; border-bottom: 1px solid #d9ccb8; font-size: 14px; color: #1e1b18;">
                                        @if (!empty($data['data_arrivo']))
                                            {{ \Carbon\Carbon::parse($data['data_arrivo'])->format('d/m/Y') }}
                                        @endif
                                    </td>
                                </tr>
                            </table>

                            <p style="margin: 0 0 8px; font-size: 14px; font-weight: bold; color: #6b6259;">
                                Messaggio:
                            </p>
                            <div
                                style="background-color: #f3ece1; border-left: 3px solid #b85d3b; padding: 14px 16px; font-size: 14px; line-height: 1.6; color: #1e1b18; white-space: pre-line;">
                                {{ $data['messaggio'] }}
                            </div>

                            <!-- Bottone risposta rapida (Terracotta 700) -->
                            <div style="margin-top: 24px; text-align: center;">
                                <a href="mailto:{{ $data['email'] }}?subject=Re:%20Richiesta%20informazioni%20Ca'%20di%20Franco"
                                    style="display: inline-block; background-color: #a24e2e; color: #fffdf9; text-decoration: none; padding: 11px 22px; border-radius: 999px; font-size: 14px; font-weight: bold;">
                                    Rispondi a {{ $data['nome'] }}
                                </a>
                            </div>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td
                            style="background-color: #f3ece1; padding: 14px 24px; text-align: center; font-size: 12px; color: #6b6259; border-top: 1px solid #d9ccb8;">
                            Email generata automaticamente dal modulo contatti di Ca' di Franco B&amp;B.
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>

</html>
