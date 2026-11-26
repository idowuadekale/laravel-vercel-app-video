<x-app-layout>
    <x-slot name="header">Home page content</x-slot>

    <form action="{{ route('landing.update') }}" method="POST" enctype="multipart/form-data" autocomplete="off" class="grid gap-8">
        @csrf
        <x-admin.card title="Welcome banner" subtitle="The big heading and line under it at the top of the home page.">
            <div class="grid gap-5">
                <x-admin.input name="welcome_heading" label="Heading" :value="$landing?->welcome_heading" maxlength="255" placeholder="Your Journey with God Starts Here – Join Us!" />
                <x-admin.input name="welcome_bio" label="Short line" :value="$landing?->welcome_bio" maxlength="255" placeholder="More Than a Church. A Family. A Calling." />
            </div>
        </x-admin.card>

        <x-admin.card title="About section">
            <div class="grid gap-5 sm:grid-cols-2">
                <x-admin.input name="about_heading" label="Small heading" :value="$landing?->about_heading" maxlength="255" placeholder="About us" />
                <x-admin.image name="about_img" label="About photo" :current="$landing?->about_img" hint="Portrait photos look best. This picture can be replaced but not removed." />
                <x-admin.textarea name="about_info" label="About text" :value="$landing?->about_info" rows="6" maxlength="600" class="sm:col-span-2" hint="Up to 600 characters." />
            </div>
        </x-admin.card>

        <x-admin.card title="Contact details" subtitle="Shown in the footer and on the Contact page. Messages from the contact form are sent to this email.">
            <div class="grid gap-5 sm:grid-cols-2">
                <x-admin.input name="email" label="Email" type="email" :value="$landing?->email" :required="true" maxlength="255" />
                <x-admin.input name="phone" label="Phone" type="tel" :value="$landing?->phone" maxlength="20" placeholder="+234 ..." />
                <x-admin.input name="address" label="Address" :value="$landing?->address" maxlength="300" class="sm:col-span-2" />
            </div>
        </x-admin.card>

        <div class="form-actions flex justify-end"><x-admin.submit>Save changes</x-admin.submit></div>
    </form>
</x-app-layout>
