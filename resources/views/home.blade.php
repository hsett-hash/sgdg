@extends('layouts.app')

@section('title', 'Home - Shwe Gon Development Group')
@section('description', 'Shwe Gon Development Group (SGDG) is a premier Myanmar engineering and development firm specializing in telecom infrastructure, fiber optics, and real estate development.')

@section('content')
<!-- Hero Section -->
{{-- Example: To use an image from S3, use the helper function like this:
    <img src="{{ s3_image_url('home/hero-image.jpg') }}" alt="Hero Image">
    Or check if image exists first:
    @if(s3_image_exists('home/hero-image.jpg'))
        <img src="{{ s3_image_url('home/hero-image.jpg') }}" alt="Hero Image">
    @endif
--}}
<section class="text-white py-20" style="background: linear-gradient(135deg, #00A650 0%, #008040 50%, #006030 100%);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-4xl mx-auto">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 leading-tight">
                Building Myanmar's Future: From Iconic Landmarks to National Critical Infrastructure
            </h1>
            <p class="text-xl md:text-2xl text-white/90 mb-8 leading-relaxed">
                Shwe Gon Development Group (SGDG) is a premier Myanmar engineering and development firm. We leverage deep expertise in construction and real estate to deliver mission-critical telecommunications networks, fiber optics, and infrastructure solutions.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('about') }}" class="bg-white text-[#00A650] px-8 py-3 rounded-lg font-semibold hover:bg-[#FDB813] hover:text-white transition-colors shadow-lg" style="color: #00A650; font-weight: 600;">
                    View Our Projects
                </a>
                <a href="{{ route('contact') }}" class="bg-[#ED1C24] text-white px-8 py-3 rounded-lg font-semibold hover:bg-[#C4161D] transition-colors shadow-lg border-2 border-white" style="color: white; font-weight: 600;">
                    Contact Us
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Our Business Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Our Business</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                We are ready to Design, Build, and Maintain comprehensive infrastructure solutions.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Service 1 -->
            <div id="telecom-infrastructure" class="p-8 rounded-xl shadow-lg hover:shadow-xl transition-shadow scroll-mt-20" style="background: linear-gradient(135deg, rgba(0,166,80,0.1) 0%, rgba(0,166,80,0.05) 100%);">
                <div class="w-16 h-16 rounded-lg flex items-center justify-center mb-6" style="background-color: #00A650;">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Telecom Infrastructure & Engineering</h3>
                <ul class="space-y-2 text-gray-700">
                    <li class="flex items-start">
                        <span class="mr-2" style="color: #00A650;">•</span>
                        <span>Fiber Optic Networks: Construction of nationwide fiber backbones and FTTH networks</span>
                    </li>
                    <li class="flex items-start">
                        <span class="mr-2" style="color: #00A650;">•</span>
                        <span>Tower & Microwave Installation: End-to-end erection and maintenance</span>
                    </li>
                    <li class="flex items-start">
                        <span class="mr-2" style="color: #00A650;">•</span>
                        <span>Pole Management: Construction, replacement, and sharing of telecom poles</span>
                    </li>
                </ul>
            </div>

            <!-- Service 2 -->
            <div id="network-maintenance" class="p-8 rounded-xl shadow-lg hover:shadow-xl transition-shadow scroll-mt-20" style="background: linear-gradient(135deg, rgba(253,184,19,0.15) 0%, rgba(253,184,19,0.05) 100%);">
                <div class="w-16 h-16 rounded-lg flex items-center justify-center mb-6" style="background-color: #FDB813;">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Network Maintenance & Optimization</h3>
                <ul class="space-y-2 text-gray-700">
                    <li class="flex items-start">
                        <span class="mr-2" style="color: #FDB813;">•</span>
                        <span>Digital Asset Management: Utilizing GIS/GPS to map and record pole locations</span>
                    </li>
                    <li class="flex items-start">
                        <span class="mr-2" style="color: #FDB813;">•</span>
                        <span>Infrastructure Rehabilitation: Strengthening and replacing aging infrastructure</span>
                    </li>
                    <li class="flex items-start">
                        <span class="mr-2" style="color: #FDB813;">•</span>
                        <span>Cable Cleanup: Organizing and decluttering complex cable runs</span>
                    </li>
                </ul>
            </div>

            <!-- Service 3 -->
            <div id="critical-connectivity" class="p-8 rounded-xl shadow-lg hover:shadow-xl transition-shadow scroll-mt-20" style="background: linear-gradient(135deg, rgba(237,28,36,0.1) 0%, rgba(237,28,36,0.05) 100%);">
                <div class="w-16 h-16 rounded-lg flex items-center justify-center mb-6" style="background-color: #ED1C24;">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Mission-Critical Connectivity</h3>
                <ul class="space-y-2 text-gray-700">
                    <li class="flex items-start">
                        <span class="mr-2" style="color: #ED1C24;">•</span>
                        <span>National Critical Infrastructure: High-security, real-time fiber networks</span>
                    </li>
                    <li class="flex items-start">
                        <span class="mr-2" style="color: #ED1C24;">•</span>
                        <span>Oil & Gas Sector: Real-time connectivity for energy operations</span>
                    </li>
                    <li class="flex items-start">
                        <span class="mr-2" style="color: #ED1C24;">•</span>
                        <span>Secure Corporate Networks: High-availability infrastructure for ISPs</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Key Projects Section -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Key Projects & Experience</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Proven track record in telecommunications and real estate development
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Telecommunications -->
            <div class="bg-white p-8 rounded-xl shadow-lg">
                <h3 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                    <span class="w-2 h-8 rounded-full mr-4" style="background-color: #00A650;"></span>
                    Telecommunications
                </h3>
                <ul class="space-y-4 text-gray-700">
                    <li class="flex items-start">
                        <svg class="w-5 h-5 mr-3 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20" style="color: #00A650;">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <span><strong>GlobalNet Technology:</strong> Key construction partner for one of Myanmar's largest fiber infrastructure companies</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 mr-3 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20" style="color: #00A650;">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <span><strong>Oil & Gas Sector (MPT Partnership):</strong> Real-time fiber connectivity for Petronas, PTTEP, Total E&P, and Gulf of Thailand</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 mr-3 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20" style="color: #00A650;">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <span><strong>ISP & Mobile Networks:</strong> Mission-critical infrastructure for Ooredoo, Telenor (ATOM), and GlobalNet</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 mr-3 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20" style="color: #00A650;">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <span><strong>Yangon Pole Construction:</strong> Extensive experience constructing telecom poles across Yangon region</span>
                    </li>
                </ul>
            </div>

            <!-- Real Estate & Construction -->
            <div class="bg-white p-8 rounded-xl shadow-lg">
                <h3 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                    <span class="w-2 h-8 rounded-full mr-4" style="background-color: #FDB813;"></span>
                    Real Estate & Construction
                </h3>
                <ul class="space-y-4 text-gray-700">
                    <li class="flex items-start">
                        <svg class="w-5 h-5 mr-3 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20" style="color: #FDB813;">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <span><strong>Flagship Landmark Project:</strong> Developer of a significant mixed-use development on four acres of land in Yangon, approved by the Myanmar Investment Commission (MIC)</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 mr-3 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20" style="color: #FDB813;">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <span><strong>YCDC & Government Collaboration:</strong> Extensive history of working with the Yangon City Development Committee and various government agencies on compliant, high-standard construction</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Strategic Initiatives Section -->
<section class="py-20 text-white" style="background: linear-gradient(135deg, #00A650 0%, #008040 100%);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Strategic Initiatives: The Future of Connectivity</h2>
            <p class="text-xl text-white/90 max-w-3xl mx-auto">
                SGDG is pioneering new models for public-private partnership in telecom
            </p>
        </div>

        <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-8 md:p-12 max-w-4xl mx-auto">
            <h3 class="text-2xl font-bold mb-6">The MPT Pole Sharing & BTO Proposal</h3>
            <p class="text-lg text-white/90 mb-6">
                We are proposing a transformative "Build-Transfer-Operate" (BTO) partnership to modernize Myanmar's telecom assets.
            </p>
            <ul class="space-y-4 text-white/90">
                <li class="flex items-start">
                    <svg class="w-6 h-6 text-white mr-3 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <span><strong class="text-white">100% Investment:</strong> SGDG is prepared to fully fund the rehabilitation of aging pole networks</span>
                </li>
                <li class="flex items-start">
                    <svg class="w-6 h-6 text-white mr-3 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <span><strong class="text-white">Revenue Generation:</strong> By systematizing Core Leasing and FTTH Port Leasing, we aim to create new revenue streams for national operators while handling all maintenance and operations</span>
                </li>
                <li class="flex items-start">
                    <svg class="w-6 h-6 text-white mr-3 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <span><strong class="text-white">Urban Renewal:</strong> A commitment to decluttering fiber cables and replacing damaged poles to improve city aesthetics and safety</span>
                </li>
            </ul>
        </div>
    </div>
</section>
@endsection
