@extends('layouts.sidebar')

@section('title', 'Cookie Policy – Blackstar Records')

@section('head')
<style>
    .policy-page {
        max-width: 860px;
        margin: 0 auto;
        padding: 4rem 2rem 6rem;
    }
    .policy-page h1 {
        font-size: 2rem;
        font-weight: 800;
        letter-spacing: -0.5px;
        margin-bottom: 0.5rem;
    }
    .policy-page .updated {
        font-size: 0.8rem;
        color: #888;
        letter-spacing: 1px;
        text-transform: uppercase;
        margin-bottom: 3rem;
    }
    .policy-page h2 {
        font-size: 1.1rem;
        font-weight: 700;
        margin: 2.5rem 0 0.75rem;
    }
    .policy-page p, .policy-page li {
        font-size: 0.95rem;
        line-height: 1.85;
        color: #333;
    }
    .policy-page ul {
        padding-left: 1.5rem;
        margin: 0.5rem 0;
    }
    .policy-page table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.875rem;
        margin: 1rem 0;
    }
    .policy-page th {
        background: #111;
        color: #fff;
        text-align: left;
        padding: 0.6rem 1rem;
        font-weight: 600;
    }
    .policy-page td {
        padding: 0.6rem 1rem;
        border-bottom: 1px solid #e5e5e5;
        color: #444;
        vertical-align: top;
    }
    .policy-page tr:last-child td { border-bottom: none; }
    .policy-page a { color: #000; text-decoration: underline; }
</style>
@endsection

@section('content')
<div class="policy-page">
    <h1>Cookie Policy</h1>
    <p class="updated">Ultimo aggiornamento: {{ date('d/m/Y') }}</p>

    <p>
        Il presente sito web (<strong>blackstarrecords.it</strong>, di seguito "Sito") utilizza cookie e tecnologie simili per garantirne il corretto funzionamento, analizzarne l'utilizzo e migliorare l'esperienza degli utenti. Questa policy spiega cosa sono i cookie, quali usiamo e come puoi controllarli.
    </p>

    <h2>1. Cosa sono i cookie</h2>
    <p>
        I cookie sono piccoli file di testo che i siti web salvano sul browser o sul dispositivo dell'utente al momento della visita. Permettono al sito di ricordare le azioni e le preferenze dell'utente (come lingua, dimensione dei caratteri, impostazioni di visualizzazione) per un certo periodo di tempo, così che non vengano reinserite ogni volta che si torna sul sito o si naviga tra le pagine.
    </p>

    <h2>2. Tipologie di cookie utilizzati</h2>

    <h2 style="font-size:0.95rem; margin-top:1.5rem;">2.1 Cookie tecnici (strettamente necessari)</h2>
    <p>Sono indispensabili per il funzionamento del Sito. Senza di essi alcuni servizi non potrebbero essere forniti. Non richiedono il consenso dell'utente.</p>
    <table>
        <thead>
            <tr><th>Nome</th><th>Fornitore</th><th>Scopo</th><th>Durata</th></tr>
        </thead>
        <tbody>
            <tr>
                <td><code>XSRF-TOKEN</code></td>
                <td>Blackstar Records</td>
                <td>Protezione contro attacchi CSRF (Cross-Site Request Forgery)</td>
                <td>Sessione</td>
            </tr>
            <tr>
                <td><code>blackstar_records_session</code></td>
                <td>Blackstar Records</td>
                <td>Gestione della sessione utente</td>
                <td>2 ore</td>
            </tr>
            <tr>
                <td><code>cookies_accepted</code></td>
                <td>Blackstar Records</td>
                <td>Memorizza la preferenza di consenso ai cookie</td>
                <td>6 mesi</td>
            </tr>
        </tbody>
    </table>

    <h2 style="font-size:0.95rem; margin-top:1.5rem;">2.2 Cookie analitici</h2>
    <p>Raccolgono informazioni in forma anonima su come i visitatori utilizzano il Sito (pagine visitate, tempo di permanenza, ecc.). Sono attivati solo previo consenso.</p>
    <p>Al momento il Sito non utilizza cookie analitici di terze parti.</p>

    <h2 style="font-size:0.95rem; margin-top:1.5rem;">2.3 Cookie di profilazione / marketing</h2>
    <p>Al momento il Sito non utilizza cookie di profilazione o marketing di terze parti.</p>

    <h2>3. Cookie di terze parti</h2>
    <p>
        Il Sito può caricare risorse esterne (font da <strong>fonts.bunny.net</strong>, script da <strong>unpkg.com</strong>) che potrebbero impostare propri cookie. Per maggiori informazioni consulta le rispettive privacy policy:
    </p>
    <ul>
        <li><a href="https://bunny.net/privacy" target="_blank" rel="noopener noreferrer">Bunny.net Privacy Policy</a></li>
        <li><a href="https://www.npmjs.com/policies/privacy" target="_blank" rel="noopener noreferrer">npm / unpkg Privacy Policy</a></li>
    </ul>

    <h2>4. Come gestire i cookie</h2>
    <p>
        Puoi controllare e/o eliminare i cookie come preferisci. Puoi eliminare tutti i cookie già presenti sul tuo dispositivo e impostare la maggior parte dei browser in modo da impedirne la memorizzazione futura. Tuttavia, se lo fai, alcune funzionalità del Sito potrebbero non funzionare correttamente.
    </p>
    <ul>
        <li><a href="https://support.google.com/chrome/answer/95647" target="_blank" rel="noopener noreferrer">Google Chrome</a></li>
        <li><a href="https://support.mozilla.org/it/kb/Gestione-dei-cookie" target="_blank" rel="noopener noreferrer">Mozilla Firefox</a></li>
        <li><a href="https://support.apple.com/it-it/guide/safari/sfri11471/mac" target="_blank" rel="noopener noreferrer">Apple Safari</a></li>
        <li><a href="https://support.microsoft.com/it-it/help/17442/windows-internet-explorer-delete-manage-cookies" target="_blank" rel="noopener noreferrer">Microsoft Edge / Internet Explorer</a></li>
    </ul>

    <h2>5. Modifiche alla presente policy</h2>
    <p>
        Blackstar Records si riserva il diritto di modificare questa Cookie Policy in qualsiasi momento. Le modifiche saranno pubblicate su questa pagina con aggiornamento della data in cima al documento. Si consiglia di consultare periodicamente questa pagina.
    </p>

    <h2>6. Contatti</h2>
    <p>
        Per qualsiasi domanda relativa alla presente Cookie Policy puoi contattarci tramite la pagina <a href="{{ url('contact') }}">Contatti</a>.
    </p>
</div>
@endsection
