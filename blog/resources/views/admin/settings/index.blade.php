@extends('layouts.admin')

@section('title', 'Settings')
@section('header-title', 'Manage Settings')

@section('content')
    <div class="bg-white p-8 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">System Settings</h2>

        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- General Settings -->
            <div class="mb-8 pb-8 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">General Settings</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="site_name" class="block text-gray-700 text-sm font-bold mb-2">Website Name</label>
                        <input type="text" id="site_name" name="site_name" value="{{ old('site_name', $settings->get('site_name', config('app.name'))) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                    </div>
                    <div>
                        <label for="site_description" class="block text-gray-700 text-sm font-bold mb-2">Website Description</label>
                        <input type="text" id="site_description" name="site_description" value="{{ old('site_description', $settings->get('site_description')) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="site_logo" class="block text-gray-700 text-sm font-bold mb-2">Website Logo</label>
                        @if($settings->get('site_logo'))
                            <div class="mb-2">
                                <img src="{{ $settings->get('site_logo') }}" alt="Logo" class="h-12 bg-gray-100 p-1 rounded">
                            </div>
                        @endif
                        <input type="file" id="site_logo" name="site_logo" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                    </div>
                    <div>
                        <label for="site_favicon" class="block text-gray-700 text-sm font-bold mb-2">Website Favicon</label>
                        @if($settings->get('site_favicon'))
                            <div class="mb-2">
                                <img src="{{ $settings->get('site_favicon') }}" alt="Favicon" class="h-12 w-12 bg-gray-100 p-1 rounded">
                            </div>
                        @endif
                        <input type="file" id="site_favicon" name="site_favicon" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="mb-8 pb-8 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">Contact Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="contact_email" class="block text-gray-700 text-sm font-bold mb-2">Contact Email</label>
                        <input type="email" id="contact_email" name="contact_email" value="{{ old('contact_email', $settings->get('contact_email')) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="contact_phone" class="block text-gray-700 text-sm font-bold mb-2">Contact Phone</label>
                        <input type="text" id="contact_phone" name="contact_phone" value="{{ old('contact_phone', $settings->get('contact_phone')) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="md:col-span-2">
                        <label for="contact_address" class="block text-gray-700 text-sm font-bold mb-2">Contact Address</label>
                        <input type="text" id="contact_address" name="contact_address" value="{{ old('contact_address', $settings->get('contact_address')) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>
            </div>

            <!-- Social Media -->
            <div class="mb-8 pb-8 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">Social Media Links</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="social_facebook" class="block text-gray-700 text-sm font-bold mb-2">Facebook URL</label>
                        <input type="url" id="social_facebook" name="social_facebook" value="{{ old('social_facebook', $settings->get('social_facebook')) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="https://facebook.com/yourpage">
                    </div>
                    <div>
                        <label for="social_twitter" class="block text-gray-700 text-sm font-bold mb-2">Twitter URL</label>
                        <input type="url" id="social_twitter" name="social_twitter" value="{{ old('social_twitter', $settings->get('social_twitter')) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="https://twitter.com/yourhandle">
                    </div>
                    <div>
                        <label for="social_instagram" class="block text-gray-700 text-sm font-bold mb-2">Instagram URL</label>
                        <input type="url" id="social_instagram" name="social_instagram" value="{{ old('social_instagram', $settings->get('social_instagram')) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="https://instagram.com/yourprofile">
                    </div>
                    <div>
                        <label for="social_linkedin" class="block text-gray-700 text-sm font-bold mb-2">LinkedIn URL</label>
                        <input type="url" id="social_linkedin" name="social_linkedin" value="{{ old('social_linkedin', $settings->get('social_linkedin')) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="https://linkedin.com/company/yourcompany">
                    </div>
                </div>
            </div>

            <!-- SEO Settings -->
            <div class="mb-8 pb-8 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">Default SEO Settings</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label for="seo_meta_title" class="block text-gray-700 text-sm font-bold mb-2">Default Meta Title</label>
                        <input type="text" id="seo_meta_title" name="seo_meta_title" value="{{ old('seo_meta_title', $settings->get('seo_meta_title')) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="md:col-span-2">
                        <label for="seo_meta_description" class="block text-gray-700 text-sm font-bold mb-2">Default Meta Description</label>
                        <textarea id="seo_meta_description" name="seo_meta_description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('seo_meta_description', $settings->get('seo_meta_description')) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- SMTP Settings -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">SMTP Settings</h3>
                <p class="text-sm text-gray-500 mb-4">Note: These settings are stored in the database for reference. To make them active, update your <code>.env</code> file accordingly.</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="smtp_host" class="block text-gray-700 text-sm font-bold mb-2">SMTP Host</label>
                        <input type="text" id="smtp_host" name="smtp_host" value="{{ old('smtp_host', $settings->get('smtp_host')) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="smtp_port" class="block text-gray-700 text-sm font-bold mb-2">SMTP Port</label>
                        <input type="text" id="smtp_port" name="smtp_port" value="{{ old('smtp_port', $settings->get('smtp_port')) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="smtp_username" class="block text-gray-700 text-sm font-bold mb-2">SMTP Username</label>
                        <input type="text" id="smtp_username" name="smtp_username" value="{{ old('smtp_username', $settings->get('smtp_username')) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="smtp_password" class="block text-gray-700 text-sm font-bold mb-2">SMTP Password</label>
                        <input type="password" id="smtp_password" name="smtp_password" value="{{ old('smtp_password', $settings->get('smtp_password')) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="smtp_encryption" class="block text-gray-700 text-sm font-bold mb-2">SMTP Encryption</label>
                        <select id="smtp_encryption" name="smtp_encryption" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="">None</option>
                            <option value="tls" {{ old('smtp_encryption', $settings->get('smtp_encryption')) == 'tls' ? 'selected' : '' }}>TLS</option>
                            <option value="ssl" {{ old('smtp_encryption', $settings->get('smtp_encryption')) == 'ssl' ? 'selected' : '' }}>SSL</option>
                        </select>
                    </div>
                    <div>
                        <label for="smtp_from_address" class="block text-gray-700 text-sm font-bold mb-2">From Address</label>
                        <input type="email" id="smtp_from_address" name="smtp_from_address" value="{{ old('smtp_from_address', $settings->get('smtp_from_address')) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="smtp_from_name" class="block text-gray-700 text-sm font-bold mb-2">From Name</label>
                        <input type="text" id="smtp_from_name" name="smtp_from_name" value="{{ old('smtp_from_name', $settings->get('smtp_from_name')) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-6 border-t border-gray-200">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-md transition duration-150">Save Settings</button>
            </div>
        </form>
    </div>
@endsection