<x-guest-layout>
    <!-- Hero Section -->
    <section class="relative py-20 overflow-hidden hero-bg">
        <div class="container mx-auto px-32">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div class="space-y-8">
                    <h1 class="text-5xl lg:text-6xl font-bold leading-tight">
                        CONNECTING CLIENTS IN NEED TO FREELANCERS WHO DELIVER
                    </h1>

                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4">
                        <button class="bg-yellow-400 text-gray-900 px-8 py-4 rounded-md hover:bg-yellow-300 transition-colors font-bold text-lg">
                            Hire
                        </button>
                        <button class="border-2 border-yellow-400 text-yellow-400 px-8 py-4 rounded-md hover:bg-yellow-400 hover:text-gray-900 transition-colors font-bold text-lg">
                            Jobs
                        </button>
                    </div>
                </div>

                <!-- Right Graphic -->
                <div class="flex justify-center lg:justify-end">
                    <div class="relative flex items-center justify-center">
                        <!-- Main graphic -->
                        <div class="relative">
                            <img src="{{ asset('Images/22421018_36748616061539-Photoroom.png') }}"
                                alt="FutureStepJobs Graphic"
                                class="main-graphic"
                                loading="lazy">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Explore Fields Section -->
    <section class="section-bg py-20">
        <div class="container mx-auto px-16">
            <h2 class="text-4xl font-bold text-center mb-16">EXPLORE THE FIELDS</h2>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
                <!-- Development -->
                <div class="bg-[#1E1E1E] rounded-xl p-6 text-center hover:bg-[#333333] transition-colors cursor-pointer group border-2 border-yellow-400">
                    <div class="mb-4 flex justify-center">
                        <img src="{{ asset('Images/code.png') }}" alt="Development" class="w-16 h-16 group-hover:scale-110 transition-transform" loading="lazy">
                    </div>
                    <h3 class="font-semibold text-sm">DEVELOPMENT</h3>
                </div>

                <!-- Design & Creative -->
                <div class="bg-[#1E1E1E] rounded-xl p-6 text-center hover:bg-[#333333] transition-colors cursor-pointer group border-2 border-yellow-400">
                    <div class="mb-4 flex justify-center">
                        <img src="{{ asset('Images/digital-art.png') }}" alt="Design & Creative" class="w-16 h-16 group-hover:scale-110 transition-transform" loading="lazy">
                    </div>
                    <h3 class="font-semibold text-sm">DESIGN &<br>CREATIVE</h3>
                </div>

                <!-- AI Services -->
                <div class="bg-[#1E1E1E] rounded-xl p-6 text-center hover:bg-[#333333] transition-colors cursor-pointer group border-2 border-yellow-400">
                    <div class="mb-4 flex justify-center">
                        <img src="{{ asset('Images/artificial-intelligence.png') }}" alt="AI Services" class="w-16 h-16 group-hover:scale-110 transition-transform" loading="lazy">
                    </div>
                    <h3 class="font-semibold text-sm">AI SERVICES</h3>
                </div>

                <!-- Marketing & Sales -->
                <div class="bg-[#1E1E1E] rounded-xl p-6 text-center hover:bg-[#333333] transition-colors cursor-pointer group border-2 border-yellow-400">
                    <div class="mb-4 flex justify-center">
                        <img src="{{ asset('Images/marketing.png') }}" alt="Marketing & Sales" class="w-16 h-16 group-hover:scale-110 transition-transform" loading="lazy">
                    </div>
                    <h3 class="font-semibold text-sm">MARKETING &<br>SALES</h3>
                </div>

                <!-- Translation -->
                <div class="bg-[#1E1E1E] rounded-xl p-6 text-center hover:bg-[#333333] transition-colors cursor-pointer group border-2 border-yellow-400">
                    <div class="mb-4 flex justify-center">
                        <img src="{{ asset('Images/user.png') }}" alt="Translation" class="w-16 h-16 group-hover:scale-110 transition-transform" loading="lazy">
                    </div>
                    <h3 class="font-semibold text-sm">TRANSLATION</h3>
                </div>

                <!-- Admin & Support -->
                <div class="bg-[#1E1E1E] rounded-xl p-6 text-center hover:bg-[#333333] transition-colors cursor-pointer group border-2 border-yellow-400">
                    <div class="mb-4 flex justify-center">
                        <img src="{{ asset('Images/user (1).png') }}" alt="Admin & Support" class="w-16 h-16 group-hover:scale-110 transition-transform" loading="lazy">
                    </div>
                    <h3 class="font-semibold text-sm">ADMIN & SUPPORT</h3>
                </div>

                <!-- Finance & Accounting -->
                <div class="bg-[#1E1E1E] rounded-xl p-6 text-center hover:bg-[#333333] transition-colors cursor-pointer group border-2 border-yellow-400">
                    <div class="mb-4 flex justify-center">
                        <img src="{{ asset('Images/balance.png') }}" alt="Finance & Accounting" class="w-16 h-16 group-hover:scale-110 transition-transform" loading="lazy">
                    </div>
                    <h3 class="font-semibold text-sm">FINANCE &<br>ACCOUNTING</h3>
                </div>

                <!-- Legal -->
                <div class="bg-[#1E1E1E] rounded-xl p-6 text-center hover:bg-[#333333] transition-colors cursor-pointer group border-2 border-yellow-400">
                    <div class="mb-4 flex justify-center">
                        <img src="{{ asset('Images/fountain-pen-close-up.png') }}" alt="Legal" class="w-16 h-16 group-hover:scale-110 transition-transform" loading="lazy">
                    </div>
                    <h3 class="font-semibold text-sm">LEGAL</h3>
                </div>

                <!-- HR & Training -->
                <div class="bg-[#1E1E1E] rounded-xl p-6 text-center hover:bg-[#333333] transition-colors cursor-pointer group border-2 border-yellow-400">
                    <div class="mb-4 flex justify-center">
                        <img src="{{ asset('Images/user.png') }}" alt="HR & Training" class="w-16 h-16 group-hover:scale-110 transition-transform" loading="lazy">
                    </div>
                    <h3 class="font-semibold text-sm">HR & TRAINING</h3>
                </div>

                <!-- Engineering & Architecture -->
                <div class="bg-[#1E1E1E] rounded-xl p-6 text-center hover:bg-[#333333] transition-colors cursor-pointer group border-2 border-yellow-400">
                    <div class="mb-4 flex justify-center">
                        <img src="{{ asset('Images/cogwheel-setting.png') }}" alt="Engineering & Architecture" class="w-16 h-16 group-hover:scale-110 transition-transform" loading="lazy">
                    </div>
                    <h3 class="font-semibold text-sm">ENGINEERING &<br>ARCHITECTURE</h3>
                </div>
            </div>
        </div>
    </section>

    <!-- How to Start - Process Section -->
    <section class="section-bg py-20">
        <div class="container mx-auto px-16">
            <h2 class="text-4xl font-bold text-center mb-16">HOW TO START AS A CLIENT</h2>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Post Jobs -->
                
                <div class="bg-[#1E1E1E] rounded-xl p-8 text-center transition-colors border-2 border-yellow-400">
                    <div class="mb-6 flex justify-center">
                        <img src="{{ asset('Images/we-are-hiring-digital-collage.jpg') }}" alt="Post Jobs" class="w-32 h-24 object-cover rounded-lg" loading="lazy">
                    </div>
                    <h3 class="text-xl font-bold mb-4">POST JOBS</h3>
                    <p class="text-gray-300 text-sm leading-relaxed">
                        Start by creating a detailed job post outlining your project requirements, budget, and timeline.
                    </p>
                    <a href="{{ route('register') }}">
                    <button class="mt-6 bg-yellow-400 text-gray-900 px-6 py-2 rounded-md hover:bg-yellow-300 transition-colors font-medium">
                        Create a job post
                    </button>
                    </a>
                </div>
                

                <!-- Hire Experts -->
                
                <div class="bg-[#1E1E1E] rounded-xl p-8 text-center transition-colors border-2 border-yellow-400">
                    <div class="mb-6 flex justify-center">
                        <img src="{{ asset('Images/interviewer-reading-applicants-long-resume.jpg') }}" alt="Hire Experts" class="w-32 h-24 object-cover rounded-lg" loading="lazy">
                    </div>
                    <h3 class="text-xl font-bold mb-4">HIRE EXPERTS</h3>
                    <p class="text-gray-300 text-sm leading-relaxed">
                        Screen, interview, or book a consult with an expert before hiring.
                    </p>
                    <a href="{{ route('register') }}">
                    <button class="mt-6 bg-yellow-400 text-gray-900 px-6 py-2 rounded-md hover:bg-yellow-300 transition-colors font-medium">
                        Explore experts
                    </button>
                    </a>
                </div>
                

                <!-- Pay When Work is Done -->
                
                <div class="bg-[#1E1E1E] rounded-xl p-8 text-center transition-colors border-2 border-yellow-400">
                    <div class="mb-6 flex justify-center">
                        <img src="{{ asset('Images/close-up-hispanic-man-giving-his-credit-card-sales-representative-travel-agency-pay-his-business-trip-holiday-vacation.jpg') }}" alt="Pay When Work is Done" class="w-32 h-24 object-cover rounded-lg" loading="lazy">
                    </div>
                    <h3 class="text-xl font-bold mb-4">PAY WHEN WORK IS DONE</h3>
                    <p class="text-gray-300 text-sm leading-relaxed">
                        Release payments after approving work, by milestone or upon project completion.
                    </p>
                    <a href="{{ route('register') }}">
                    <button class="mt-6 bg-yellow-400 text-gray-900 px-6 py-2 rounded-md hover:bg-yellow-300 transition-colors font-medium">
                        View pricing
                    </button>
                    </a>
                </div>
                
            </div>
        </div>
    </section>

    <!-- How to Start as Freelancer - Process Section -->
    <section class="section-bg py-20">
        <div class="container mx-auto px-16">
            <h2 class="text-4xl font-bold text-center mb-16">HOW TO START AS A FREELANCER</h2>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Create Profile -->
                
                <div class="bg-[#1E1E1E] rounded-xl p-8 text-center transition-colors border-2 border-yellow-400">
                    <div class="mb-6 flex justify-center">
                        <img src="{{ asset('Images/Professional-Overview-of-Customer-Profile-with-Challenges-and-Benefits.png') }}" alt="Pay When Work is Done" class="w-32 h-24 object-cover rounded-lg" loading="lazy">
                    </div>
                    <h3 class="text-xl font-bold mb-4">CREATE PROFILE</h3>
                    <p class="text-gray-300 text-sm leading-relaxed">
                        Create your profile to highlight your best work and attract top clients.
                    </p>
                    <a href="{{ route('register') }}">
                    <button class="mt-6 bg-yellow-400 text-gray-900 px-6 py-2 rounded-md hover:bg-yellow-300 transition-colors font-medium">
                        Create profile
                    </button>
                    </a>
                </div>
                

                <!-- Find Jobs -->
                
                <div class="bg-[#1E1E1E] rounded-xl p-8 text-center transition-colors border-2 border-yellow-400">
                    <div class="mb-6 flex justify-center">
                        <img src="{{ asset('Images/pexels-fauxels-3184465-760x430.jpg') }}" alt="Pay When Work is Done" class="w-32 h-24 object-cover rounded-lg" loading="lazy">
                    </div>
                    <h3 class="text-xl font-bold mb-4">FIND JOBS</h3>
                    <p class="text-gray-300 text-sm leading-relaxed">
                        Negotiate rates for the projects you want or reply to invites from clients.
                    </p>
                    <a href="{{ route('register') }}">
                    <button class="mt-6 bg-yellow-400 text-gray-900 px-6 py-2 rounded-md hover:bg-yellow-300 transition-colors font-medium">
                        Find jobs
                    </button>
                    </a>
                </div>
                

                <!-- Get Paid -->
                
                <div class="bg-[#1E1E1E] rounded-xl p-8 text-center transition-colors border-2 border-yellow-400">
                    <div class="mb-6 flex justify-center">
                        <img src="{{ asset('Images/Freelancer-News-Image-Size-7-750x350.png') }}" alt="Pay When Work is Done" class="w-32 h-24 object-cover rounded-lg" loading="lazy">
                    </div>
                    <h3 class="text-xl font-bold mb-4">GET PAID</h3>
                    <p class="text-gray-300 text-sm leading-relaxed">
                        Land a contract, do the work you love <br>and get paid on time.
                    </p>
                    <a href="{{ route('register') }}">
                    <button class="mt-6 bg-yellow-400 text-gray-900 px-6 py-2 rounded-md hover:bg-yellow-300 transition-colors font-medium">
                        View payments
                    </button>
                    </a>
                </div>
        </div>
    </section>

    <!-- Pricing Plans - Pricing Section -->
    <section class="section-bg py-20">
        <div class="container mx-auto px-16">
            <h2 class="text-4xl font-bold text-center mb-16">PRICING PLANS</h2>

            <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                <!-- Marketplace -->
                <div class="bg-[#1E1E1E] rounded-xl p-8 border-2 border-gray-700 hover:border-yellow-400 transition-colors">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold">MARKETPLACE</h3>
                        <span class="bg-green-600 text-white px-3 py-1 rounded-full text-sm">5% FEE AFTER HIRING</span>
                    </div>

                    <p class="text-gray-300 mb-6">
                        For starting out on our global freelancer marketplace
                    </p>

                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center text-sm">
                            <span class="text-green-400 mr-2">✓</span>
                            Free to post jobs on our global freelance marketplace
                        </li>
                        <li class="flex items-center text-sm">
                            <span class="text-green-400 mr-2">✓</span>
                            AI-powered features
                        </li>
                        <li class="flex items-center text-sm">
                            <span class="text-green-400 mr-2">✓</span>
                            Collaboration and project tracking tools
                        </li>
                    </ul>

                    <button class="w-full bg-yellow-400 text-gray-900 py-3 rounded-md hover:bg-yellow-300 transition-colors font-bold">
                        Get started for free
                    </button>
                </div>

                <!-- Business Plus -->
                <div class="bg-[#1E1E1E] rounded-xl p-8 border-2 border-gray-700 hover:border-yellow-400 transition-colors">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold">BUSINESS PLUS</h3>
                        <span class="bg-blue-600 text-white px-3 py-1 rounded-full text-sm">10% FEE AFTER HIRING</span>
                    </div>

                    <p class="text-gray-300 mb-6">
                        For growing businesses with premium features and support
                    </p>

                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center text-sm">
                            <span class="text-green-400 mr-2">✓</span>
                            Access to pre-screened top 1% of talent
                        </li>
                        <li class="flex items-center text-sm">
                            <span class="text-green-400 mr-2">✓</span>
                            Premium customer support 24/7
                        </li>
                        <li class="flex items-center text-sm">
                            <span class="text-green-400 mr-2">✓</span>
                            60 invites per job post
                        </li>
                    </ul>

                    <button class="w-full bg-yellow-400 text-gray-900 py-3 rounded-md hover:bg-yellow-300 transition-colors font-bold">
                        Get started for free
                    </button>
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>
