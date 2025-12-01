<x-guest-layout>
    <!-- How to Start as a Client - Guide Section -->
    <section class="section-bg py-20">
        <div class="container mx-auto px-40">
            <h2 class="text-7xl font-bold text-center mb-16">HOW TO START AS A CLIENT</h2>

            <div class="grid md:grid-cols-1 gap-8">
                <!-- Post Jobs -->
                <a href="{{ route('register') }}">
                <div class="bg-[#1E1E1E] rounded-xl p-20 text-center transition-colors border-2 border-yellow-400">
                    <div class="mb-6 flex justify-center">
                        <img src="{{ asset('Images/we-are-hiring-digital-collage.jpg') }}" alt="Post Jobs" class="w-80 h-60 object-cover rounded-lg" loading="lazy">
                    </div>
                    <h3 class="text-4xl font-bold mb-4">POST JOBS</h3>
                    <p class="text-gray-300 text-xl leading-relaxed">
                        Start by creating a detailed job post outlining your project requirements, budget, and timeline. Use our platform to filter and match with suitable freelancers based on skills and experience. Review proposals and select the best fit for your needs. Once selected, communicate directly to finalize details and begin the project.
                    </p>
                </div>
                </a>

                <!-- Hire Experts -->
                <a href="{{ route('register') }}">
                <div class="bg-[#1E1E1E] rounded-xl p-20 text-center transition-colors border-2 border-yellow-400">
                    <div class="mb-6 flex justify-center">
                        <img src="{{ asset('Images/interviewer-reading-applicants-long-resume.jpg') }}" alt="Hire Experts" class="w-80 h-60 object-cover rounded-lg" loading="lazy">
                    </div>
                    <h3 class="text-4xl font-bold mb-4">HIRE EXPERTS</h3>
                    <p class="text-gray-300 text-xl leading-relaxed">
                        Once you have proposals, screen candidates by reviewing their profiles and portfolios. Conduct interviews or book consultations to assess their expertise. Choose the freelancer who aligns best with your project goals and hire them directly through the platform. Set clear expectations and milestones to ensure smooth collaboration.
                    </p>
                </div>
                </a>

                <!-- Pay When Work is Done -->
                <a href="{{ route('register') }}">
                <div class="bg-[#1E1E1E] rounded-xl p-20 text-center transition-colors border-2 border-yellow-400">
                    <div class="mb-6 flex justify-center">
                        <img src="{{ asset('Images/close-up-hispanic-man-giving-his-credit-card-sales-representative-travel-agency-pay-his-business-trip-holiday-vacation.jpg') }}" alt="Pay When Work is Done" class="w-80 h-60 object-cover rounded-lg" loading="lazy">
                    </div>
                    <h3 class="text-4xl font-bold mb-4">PAY WHEN WORK IS DONE</h3>
                    <p class="text-gray-300 text-xl leading-relaxed">
                        Set up milestones for your project to ensure progress. Approve work at each stage before releasing payments. Upon full project completion and your satisfaction, release the final payment securely through our system. Track all transactions in your dashboard for easy management.
                    </p>
                </div>
                </a>
            </div>
        </div>
    </section>

    <!-- How to Start as Freelancer - Guide Section -->
    <section class="section-bg py-20">
        <div class="container mx-auto px-40">
            <h2 class="text-7xl font-bold text-center mb-16">HOW TO START AS A FREELANCER</h2>

            <div class="grid md:grid-cols-1 gap-8">
                <!-- Create Profile -->
                <a href="{{ route('register') }}">
                <div class="bg-[#1E1E1E] rounded-xl p-20 text-center transition-colors border-2 border-yellow-400">
                    <div class="mb-6 flex justify-center">
                        <img src="{{ asset('Images/Professional-Overview-of-Customer-Profile-with-Challenges-and-Benefits.png') }}" alt="Create Profile" class="w-80 h-60 object-cover rounded-lg" loading="lazy">
                    </div>
                    <h3 class="text-4xl font-bold mb-4">CREATE PROFILE</h3>
                    <p class="text-gray-300 text-xl leading-relaxed">
                        Build a compelling profile by adding your skills, experience, and portfolio. Highlight your best work with descriptions and samples. Complete your profile to increase visibility and attract potential clients looking for your expertise. Update it regularly to reflect new projects and skills.
                    </p>
                </div>
                </a>

                <!-- Find Jobs -->
                <a href="{{ route('register') }}">
                <div class="bg-[#1E1E1E] rounded-xl p-20 text-center transition-colors border-2 border-yellow-400">
                    <div class="mb-6 flex justify-center">
                        <img src="{{ asset('Images/pexels-fauxels-3184465-760x430.jpg') }}" alt="Find Jobs" class="w-80 h-60 object-cover rounded-lg" loading="lazy">
                    </div>
                    <h3 class="text-4xl font-bold mb-4">FIND JOBS</h3>
                    <p class="text-gray-300 text-xl leading-relaxed">
                        Browse available job postings that match your skills. Submit proposals with your rates and approach. Respond to client invites and negotiate terms to secure projects that interest you. Use filters to find the best opportunities quickly.
                    </p>
                </div>
                </a>

                <!-- Get Paid -->
                <a href="{{ route('register') }}">
                <div class="bg-[#1E1E1E] rounded-xl p-20 text-center transition-colors border-2 border-yellow-400">
                    <div class="mb-6 flex justify-center">
                        <img src="{{ asset('Images/Freelancer-News-Image-Size-7-750x350.png') }}" alt="Get Paid" class="w-80 h-60 object-cover rounded-lg" loading="lazy">
                    </div>
                    <h3 class="text-4xl font-bold mb-4">GET PAID</h3>
                    <p class="text-gray-300 text-xl leading-relaxed">
                        Once hired, deliver high-quality work on time. Communicate regularly with clients and meet milestones. After project approval, receive payments promptly through our secure payment system. Monitor your earnings and withdraw funds easily.
                    </p>
                </div>
                </a>
            </div>
        </div>
    </section>
</x-guest-layout>
