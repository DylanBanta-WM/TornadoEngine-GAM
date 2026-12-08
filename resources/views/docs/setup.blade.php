@php
    $code = 'rounded bg-gray-100 dark:bg-gray-900 px-1 py-0.5 font-mono text-[13px] text-gray-900 dark:text-gray-100';
    $link = 'font-medium text-indigo-600 dark:text-indigo-400 underline';
    $c = fn (string $text) => '<code class="'.$code.'">'.e($text).'</code>';
    $a = fn (string $url, string $text) => '<a href="'.$url.'" target="_blank" rel="noopener" class="'.$link.'">'.e($text).'</a>';
@endphp

<x-setup.header :title="__('Set up GAM')">
    {{ __('Tornado Engine runs GAM in its own container. It needs three files that GAM makes when you set it up: oauth2.txt, oauth2service.json and client_secrets.json. You make them once, on any computer, and upload them.') }}
</x-setup.header>

<div class="mt-6 px-6 sm:px-8 pb-6 sm:pb-8 space-y-6 text-sm text-gray-700 dark:text-gray-300">
    <p>{!! __('These steps are derived from :link, which covers each one in more detail.', ['link' => $a('https://github.com/GAM-team/GAM/wiki/How-to-Install-GAM7', __('GAM\'s install guide'))]) !!}</p>

    <section class="space-y-2">
        <h2 class="font-semibold text-gray-900 dark:text-gray-100">{{ __('Already use GAM?') }}</h2>
        <p>{!! __('The three files are in its config folder (:dir unless you set :var). Skip to step 6.', ['dir' => $c('~/.gam'), 'var' => $c('GAMCFGDIR')]) !!}</p>
    </section>

    <section class="space-y-2">
        <h2 class="font-semibold text-gray-900 dark:text-gray-100">{{ __('1. Install GAM') }}</h2>
        <p>{{ __('You need a Google Workspace super admin account, and a Windows, Mac or Linux computer for a few minutes.') }}</p>
        <ul class="list-disc ps-5 space-y-1">
            <li>{!! __('Windows: download the :file installer from :releases and run it. Then open Command Prompt.', ['file' => $c('windows-x86_64.exe'), 'releases' => $a('https://github.com/GAM-team/GAM/releases/latest', __('GAM\'s releases'))]) !!}</li>
            <li>{!! __('Mac or Linux: in Terminal, run :cmd', ['cmd' => $c('bash <(curl -s -S -L https://git.io/gam-install)')]) !!}</li>
        </ul>
    </section>

    <section class="space-y-2">
        <h2 class="font-semibold text-gray-900 dark:text-gray-100">{{ __('2. Create GAM\'s Google project') }}</h2>
        <ol class="list-decimal ps-5 space-y-1">
            <li>{!! __('Run :cmd and enter your admin address. Sign in when the browser opens.', ['cmd' => $c('gam create project')]) !!}</li>
            <li>{{ __('GAM makes a Google Cloud project, then prints a link and waits. Open the link.') }}</li>
            <li>{{ __('For Application type choose Desktop app, name it GAM, and click Create.') }}</li>
            <li>{{ __('Paste the Client ID and Client secret it shows back into GAM.') }}</li>
        </ol>
    </section>

    <section class="space-y-2">
        <h2 class="font-semibold text-gray-900 dark:text-gray-100">{{ __('3. Let GAM act as you') }}</h2>
        <ol class="list-decimal ps-5 space-y-1">
            <li>{!! __('Run :cmd. A list of permissions appears; the ones already marked are what most districts need.', ['cmd' => $c('gam oauth create')]) !!}</li>
            <li>{!! __('Type :c, enter your admin address, and sign in when the browser opens.', ['c' => $c('c')]) !!}</li>
        </ol>
    </section>

    <section class="space-y-2">
        <h2 class="font-semibold text-gray-900 dark:text-gray-100">{{ __('4. Allow domain-wide delegation') }}</h2>
        <ol class="list-decimal ps-5 space-y-1">
            <li>{!! __('Run :cmd with your admin address.', ['cmd' => $c('gam user admin@yourdistrict.org check serviceaccount')]) !!}</li>
            <li>{{ __('The first time, the checks fail and GAM prints a link. Open it while signed in as a super admin and click Authorize. (It\'s in the Google Admin console under Security → API controls → Domain-wide delegation.)') }}</li>
            <li>{{ __('Wait a few minutes and run the same command again, until it says the service account is fully authorized.') }}</li>
        </ol>
    </section>

    <section class="space-y-2">
        <h2 class="font-semibold text-gray-900 dark:text-gray-100">{{ __('5. Check it works') }}</h2>
        <p>{!! __('Run :cmd. It shows your domain and customer ID.', ['cmd' => $c('gam info domain')]) !!}</p>
    </section>

    <section class="space-y-2">
        <h2 class="font-semibold text-gray-900 dark:text-gray-100">{{ __('6. Upload the files') }}</h2>
        <ol class="list-decimal ps-5 space-y-1">
            <li>{!! __('Find the files in GAM\'s config folder: :mac on a Mac or Linux, :win on Windows.', ['mac' => $c('~/.gam'), 'win' => $c('C:\Users\<you>\.gam')]) !!}</li>
            <li>{{ __('Under Settings → GAM, upload oauth2.txt, oauth2service.json and client_secrets.json, then click Check connection.') }}</li>
        </ol>
    </section>
</div>
