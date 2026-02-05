@extends('layouts.app')

@section('title', 'Contact Us - Shwe Gon Development Group')
@section('description', 'Get in touch with Shwe Gon Development Group. Contact us for inquiries about our telecom infrastructure, engineering services, and real estate development projects.')

@section('content')
<!-- Hero Section -->
<section class="text-white py-16" style="background: linear-gradient(135deg, #00A650 0%, #008040 50%, #006030 100%);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Contact Us</h1>
            <p class="text-xl text-white/90 max-w-3xl mx-auto">
                Get in touch with Shwe Gon Development Group
            </p>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Contact Information -->
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-8">Get in Touch</h2>
                <p class="text-lg text-gray-700 mb-8">
                    We'd love to hear from you. Whether you have a question about our services, need a quote, or want to discuss a potential project, our team is here to help.
                </p>

                <div class="space-y-6">
                    <!-- Company Info -->
                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <h3 class="text-xl font-semibold text-gray-900 mb-4">Shwe Gon Development Group Co., Ltd.</h3>
                        <p class="text-gray-600 mb-2 font-medium">Building Myanmar's Digital & Physical Foundations</p>
                    </div>

                    <!-- Address -->
                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <svg class="w-6 h-6 text-[#00A650]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">Headquarters</h4>
                                <p class="text-gray-700">
                                    Building 16, #3-01<br>
                                    Myanmar ICT Park<br>
                                    Universities' Hlaing Campus<br>
                                    Hlaing Township, Yangon, Myanmar
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <svg class="w-6 h-6 text-[#00A650]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">Phone</h4>
                                <p class="text-gray-700">
                                    <a href="tel:+951654871" class="hover:text-[#00A650] transition-colors">+95 1 654871~75</a><br>
                                    <a href="tel:+951521529" class="hover:text-[#00A650] transition-colors">+95 1 521529</a>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Fax -->
                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <svg class="w-6 h-6 text-[#00A650]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">Fax</h4>
                                <p class="text-gray-700">
                                    <a href="tel:+951654870" class="hover:text-[#00A650] transition-colors">+95 1 654870</a>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Leadership -->
                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <svg class="w-6 h-6 text-[#00A650]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">Leadership</h4>
                                <p class="text-gray-700">
                                    <strong>Shein Thu Aung</strong><br>
                                    Chairman & Co-Founder
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-8">Send us a Message</h2>
                <form action="#" method="POST" class="bg-white p-8 rounded-lg shadow-md">
                    @csrf
                    <div class="space-y-6">
                        <!-- Name -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                            <input type="text" id="name" name="name" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00A650] focus:border-[#00A650] transition-colors"
                                placeholder="Your full name">
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                            <input type="email" id="email" name="email" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00A650] focus:border-[#00A650] transition-colors"
                                placeholder="your.email@example.com">
                        </div>

                        <!-- Phone -->
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                            <input type="tel" id="phone" name="phone"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00A650] focus:border-[#00A650] transition-colors"
                                placeholder="+95 1 XXX XXX">
                        </div>

                        <!-- Subject -->
                        <div>
                            <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">Subject *</label>
                            <select id="subject" name="subject" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00A650] focus:border-[#00A650] transition-colors">
                                <option value="">Select a subject</option>
                                <option value="general">General Inquiry</option>
                                <option value="telecom">Telecom Infrastructure</option>
                                <option value="real-estate">Real Estate Development</option>
                                <option value="partnership">Partnership Opportunity</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <!-- Message -->
                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Message *</label>
                            <textarea id="message" name="message" rows="6" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors resize-none"
                                placeholder="Tell us about your project or inquiry..."></textarea>
                        </div>

                        <!-- Submit Button -->
                        <div>
                            <button type="submit"
                                class="w-full bg-[#00A650] text-white px-8 py-3 rounded-lg font-semibold hover:bg-[#008040] transition-colors shadow-lg">
                                Send Message
                            </button>
                        </div>

                        <!-- Note -->
                        <p class="text-sm text-gray-500 text-center">
                            * Required fields. We'll get back to you as soon as possible.
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Map Section (Optional - placeholder) -->
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gray-200 rounded-lg h-96 flex items-center justify-center">
            <div class="text-center text-gray-500">
                <svg class="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <p class="text-lg font-medium">Map Integration Available</p>
                <p class="text-sm mt-2">Building 16, #3-01, Myanmar ICT Park, Hlaing Township, Yangon</p>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Form validation and submission handling
    document.querySelector('form')?.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Basic form validation
        const name = document.getElementById('name').value.trim();
        const email = document.getElementById('email').value.trim();
        const subject = document.getElementById('subject').value;
        const message = document.getElementById('message').value.trim();
        
        if (!name || !email || !subject || !message) {
            alert('Please fill in all required fields.');
            return;
        }
        
        // Email validation
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            alert('Please enter a valid email address.');
            return;
        }
        
        // Here you would typically send the form data to your server
        // For now, we'll just show a success message
        alert('Thank you for your message! We will get back to you soon.');
        this.reset();
    });
</script>
@endpush
