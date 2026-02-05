@extends('layouts.app')

@section('title', 'About Us - Shwe Gon Development Group')
@section('description', 'Learn about Shwe Gon Development Group (SGDG), a 100% Myanmar citizen-owned enterprise with a distinguished legacy in construction and real estate development.')

@section('content')
<!-- Hero Section -->
<section class="text-white py-16" style="background: linear-gradient(135deg, #00A650 0%, #008040 50%, #006030 100%);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">About Us</h1>
            <p class="text-xl text-white/90 max-w-3xl mx-auto">
                Building Myanmar's Digital & Physical Foundations
            </p>
        </div>
    </div>
</section>

<!-- Who We Are Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">Who We Are</h2>
            <div class="prose prose-lg max-w-none text-gray-700">
                <p class="text-lg leading-relaxed mb-6">
                    Shwe Gon Development Group (SGDG) is a <strong>100% Myanmar citizen-owned enterprise</strong> with a distinguished legacy in construction and real estate development. Licensed by the <strong>Yangon City Development Committee (YCDC)</strong> and the <strong>Myanmar Investment Commission (MIC)</strong>, we have a proven track record of executing complex engineering projects in coordination with city councils, the Myanmar Engineering Society, and the Myanmar Earthquake Association.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Mission Section -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <div class="bg-gradient-to-br from-[#00A650]/10 to-[#00A650]/20 rounded-2xl p-8 md:p-12 border border-[#00A650]/20">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">Our Mission</h2>
                <p class="text-xl text-gray-700 leading-relaxed mb-4">
                    To drive Myanmar's digital and physical transformation. We apply the same rigor used in building our 4-acre MIC-approved flagship landmark to constructing the nation's digital backbone.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Our Approach Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">Our Approach</h2>
            <p class="text-lg text-gray-700 leading-relaxed mb-8">
                We combine financial strength with engineering precision. Whether it is a "Build-Transfer-Operate" (BTO) partnership or a real-time network for the oil and gas sector, SGDG stands for <strong>reliability, safety, and innovation</strong>.
            </p>
        </div>
    </div>
</section>

<!-- Services & Expertise Section -->
<section id="services" class="py-20 bg-gray-50 scroll-mt-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Services & Expertise</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                We are ready to Design, Build, and Maintain comprehensive infrastructure solutions.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-6xl mx-auto">
            <!-- Telecom Infrastructure -->
            <div class="bg-white p-8 rounded-xl shadow-lg">
                <div class="w-16 h-16 bg-[#00A650] rounded-lg flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">1. Telecom Infrastructure & Engineering</h3>
                <p class="text-gray-700 mb-4">
                    We specialize in the full lifecycle of telecom assets, ensuring robust connectivity for the nation.
                </p>
                <ul class="space-y-2 text-gray-700">
                    <li class="flex items-start">
                        <span class="text-[#00A650] mr-2">•</span>
                        <span><strong>Fiber Optic Networks:</strong> Construction of nationwide fiber backbones and FTTH (Fiber to the Home) networks.</span>
                    </li>
                    <li class="flex items-start">
                        <span class="text-[#00A650] mr-2">•</span>
                        <span><strong>Tower & Microwave Installation:</strong> End-to-end erection and maintenance of communication towers and microwave links.</span>
                    </li>
                    <li class="flex items-start">
                        <span class="text-[#00A650] mr-2">•</span>
                        <span><strong>Pole Management:</strong> Construction, replacement, and sharing of telecom poles to optimize urban space and reduce visual clutter.</span>
                    </li>
                </ul>
            </div>

            <!-- Network Maintenance -->
            <div class="bg-white p-8 rounded-xl shadow-lg">
                <div class="w-16 h-16 bg-green-600 rounded-lg flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">2. Network Maintenance & Optimization</h3>
                <p class="text-gray-700 mb-4">
                    Digital Asset Management: Utilizing GIS/GPS to map and record pole locations, cable types, and core counts for accurate inventory.
                </p>
                <ul class="space-y-2 text-gray-700">
                    <li class="flex items-start">
                        <span class="text-green-600 mr-2">•</span>
                        <span><strong>Infrastructure Rehabilitation:</strong> Strengthening and replacing aging infrastructure to ensure public safety and network resilience.</span>
                    </li>
                    <li class="flex items-start">
                        <span class="text-green-600 mr-2">•</span>
                        <span><strong>Cable Cleanup:</strong> Organizing and decluttering complex cable runs to align with city planning and urban beauty standards.</span>
                    </li>
                </ul>
            </div>

            <!-- Mission-Critical Connectivity -->
            <div class="bg-white p-8 rounded-xl shadow-lg md:col-span-2">
                <div class="w-16 h-16 bg-purple-600 rounded-lg flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">3. Mission-Critical Connectivity</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-2">National Critical Infrastructure:</h4>
                        <p class="text-gray-700">
                            Deployment of high-security, real-time fiber networks for the Oil & Gas and Financial sectors.
                        </p>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-2">Secure Corporate Networks:</h4>
                        <p class="text-gray-700">
                            Delivering high-availability infrastructure for ISPs and multinational corporations.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Engineering & Telecommunications Infrastructure Detail -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-8 text-center">Engineering & Telecommunications Infrastructure</h2>
            <p class="text-lg text-gray-700 mb-12 text-center">
                At Shwe Gon Development Group (SGDG), we bridge the gap between civil engineering and digital connectivity. Our services are divided into three core pillars: Network Infrastructure Construction, Digital Asset Management, and Critical Network Operations.
            </p>

            <!-- Telecom Infrastructure Construction -->
            <div class="mb-12">
                <h3 class="text-2xl font-bold text-gray-900 mb-6">1. Telecom Infrastructure Construction</h3>
                <p class="text-gray-700 mb-6">
                    We provide end-to-end deployment solutions for national and metro-level networks. Leveraging our YCDC engineering permits and construction heritage, we handle complex civil works that other telecom vendors cannot.
                </p>
                <div class="bg-gray-50 rounded-lg p-6 space-y-4">
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-2">Fiber Optic Deployment:</h4>
                        <ul class="list-disc list-inside text-gray-700 space-y-1 ml-4">
                            <li><strong>Nationwide Backbone:</strong> Construction of long-haul fiber routes connecting major cities.</li>
                            <li><strong>FTTH Expansion:</strong> Last-mile fiber deployment for residential and commercial zones.</li>
                            <li><strong>Specialized Projects:</strong> Construction of real-time fiber connectivity for the Oil & Gas sector (Petronas, PTTEP, Total E&P) and mission-critical financial networks for ISPs.</li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-2">Tower & Pole Installation:</h4>
                        <ul class="list-disc list-inside text-gray-700 space-y-1 ml-4">
                            <li><strong>Telecom Towers:</strong> Site acquisition, foundation design (civil works), and erection of communication towers.</li>
                            <li><strong>Pole Construction:</strong> Installation of concrete and iron poles for fiber distribution, executed by our team with extensive experience winning and delivering Yangon-based tenders.</li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-2">Microwave Communication:</h4>
                        <p class="text-gray-700 ml-4">Installation and alignment of microwave links for redundancy and remote connectivity.</p>
                    </div>
                </div>
            </div>

            <!-- Digital Asset Management -->
            <div class="mb-12">
                <h3 class="text-2xl font-bold text-gray-900 mb-6">2. Digital Asset Management & Pole Maintenance</h3>
                <p class="text-gray-700 mb-6">
                    We offer a specialized service package designed to modernize aging infrastructure. Using our proprietary "Audit, Digitize, Rehabilitate" workflow, we transform disorganized legacy networks into smart, manageable assets.
                </p>
                <div class="space-y-6">
                    <div class="bg-[#00A650]/10 rounded-lg p-6 border border-[#00A650]/20">
                        <h4 class="font-semibold text-gray-900 mb-3">Phase A: Digital Recording & Surveying (GIS Mapping)</h4>
                        <p class="text-gray-700 mb-3">We do not just fix poles; we digitize them. Our teams conduct ground surveys to create a complete Digital Record of your outside plant assets.</p>
                        <ul class="list-disc list-inside text-gray-700 space-y-1 ml-4">
                            <li><strong>Asset Tagging:</strong> We record specific data points for every asset: Pole ID Number and Height, Pole Type (Iron vs. Concrete), Precise GPS Location (Latitude & Longitude), Location context (Street, Ward, Township).</li>
                            <li><strong>Condition Assessment:</strong> We categorize every pole based on structural integrity—identifying those that need immediate replacement, repair, or relocation.</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 rounded-lg p-6">
                        <h4 class="font-semibold text-gray-900 mb-3">Phase B: Infrastructure Rehabilitation</h4>
                        <p class="text-gray-700 mb-3">Based on the survey data, we execute targeted maintenance to ensure safety and network stability.</p>
                        <ul class="list-disc list-inside text-gray-700 space-y-1 ml-4">
                            <li><strong>Structural Upgrades:</strong> Replacement of "End-of-Life" poles and reinforcement of weak structures to prevent collapse.</li>
                            <li><strong>Relocation Services:</strong> Moving poles that conflict with road widening or new urban planning requirements.</li>
                            <li><strong>Investment Model:</strong> For large-scale rehabilitation, we offer Build-Transfer-Operate (BTO) models where SGDG provides 100% of the capital investment for upgrades in exchange for operating rights.</li>
                        </ul>
                    </div>
                    <div class="bg-purple-50 rounded-lg p-6">
                        <h4 class="font-semibold text-gray-900 mb-3">Phase C: Cable Auditing & Urban Cleanup</h4>
                        <p class="text-gray-700 mb-3">We solve the issue of "messy fiber" that plagues urban centers.</p>
                        <ul class="list-disc list-inside text-gray-700 space-y-1 ml-4">
                            <li><strong>Cable Identification:</strong> We count and document the number of fiber cables and Core types on every pole.</li>
                            <li><strong>Revenue Assurance Audit:</strong> We cross-reference physical cable counts against Pole Leasing Data to ensure that all cables attached to the infrastructure are authorized and paying the correct fees.</li>
                            <li><strong>De-cluttering:</strong> Removal of dead cables and re-tensioning of active lines to align with city beautification policies and urban planning standards.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Critical Network Operations -->
            <div>
                <h3 class="text-2xl font-bold text-gray-900 mb-6">3. Critical Network Operations & Leasing</h3>
                <p class="text-gray-700 mb-6">
                    We manage the lifecycle of the network after construction, ensuring high uptime and monetization opportunities.
                </p>
                <div class="bg-gray-50 rounded-lg p-6 space-y-4">
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-2">Network Operations Center (NOC) Services:</h4>
                        <ul class="list-disc list-inside text-gray-700 space-y-1 ml-4">
                            <li>24/7 monitoring of fiber routes.</li>
                            <li>Rapid response teams for fiber cuts and disaster recovery.</li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-2">Infrastructure Leasing (Wholesale):</h4>
                        <ul class="list-disc list-inside text-gray-700 space-y-1 ml-4">
                            <li><strong>Core Leasing:</strong> Leasing dark fiber cores to enterprise customers and other operators.</li>
                            <li><strong>FTTH Port Sharing:</strong> Managing and leasing ports on distribution boxes to maximize infrastructure utilization.</li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-2">Strategic Partnerships (BTO):</h4>
                        <p class="text-gray-700 ml-4">
                            We operate under Build-Transfer-Operate frameworks, where we build the asset, transfer ownership to the state or principal owner (like MPT), and retain the maintenance and operation responsibilities for a fixed period (e.g., 30 years).
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
