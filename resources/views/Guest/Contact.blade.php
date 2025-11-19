<x-guest-layout>
    <!-- Hero Section -->
    <section class="section-bg py-20">
        <div class="container mx-auto px-16">
            <div class="text-center">
                <h1 class="text-5xl lg:text-6xl font-bold mb-6">CONTACT US</h1>
                <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                    Have questions about our platform? Need help with your projects? We're here to help you connect with the right freelancers and grow your business.
                </p>
            </div>
        </div>
    </section>

    <!-- Contact Form and Information Section -->
    <section class="section-bg py-20">
        <div class="container mx-auto px-16">
            <div class="grid lg:grid-cols-2 gap-12">
                <!-- Contact Form -->
                <div class="bg-[#1E1E1E] rounded-xl p-8 border-2 border-yellow-400">
                    <h2 class="text-3xl font-bold mb-6 text-center">SEND US A MESSAGE</h2>

                    <form class="space-y-6">
                        <!-- Name Field -->
                        <div>
                            <label for="name" class="block text-sm font-medium mb-2">Full Name</label>
                            <input type="text" id="name" name="name"
                                   class="w-full px-4 py-3 bg-[#1E1E1E] border border-white rounded-md text-white placeholder-gray focus:outline-none focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400 transition-colors"
                                   placeholder="Enter your full name" required>
                        </div>

                        <!-- Email Field -->
                        <div>
                            <label for="email" class="block text-sm font-medium mb-2">Email Address</label>
                            <input type="email" id="email" name="email"
                                   class="w-full px-4 py-3 bg-[#1E1E1E] border border-white rounded-md text-white placeholder-gray focus:outline-none focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400 transition-colors"
                                   placeholder="Enter your email address" required>
                        </div>

                        <!-- Subject Field -->
                        <div>
                            <label for="subject" class="block text-sm font-medium mb-2">Subject</label>
                            <select id="subject" name="subject"
                                   class="w-full px-4 py-3 bg-[#1E1E1E] border border-white rounded-md text-white placeholder-gray focus:outline-none focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400 transition-colors" required>
                                <option value="">Select a subject</option>
                                <option value="general">General Inquiry</option>
                                <option value="support">Technical Support</option>
                                <option value="business">Business Partnership</option>
                                <option value="freelancer">Freelancer Related</option>
                                <option value="client">Client Related</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <!-- Message Field -->
                        <div>
                            <label for="message" class="block text-sm font-medium mb-2">Message</label>
                            <textarea id="message" name="message" rows="6"
                                      class="w-full px-4 py-3 bg-[#1E1E1E] border border-white rounded-md text-white placeholder-gray-400 focus:outline-none focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400 transition-colors resize-vertical"
                                      placeholder="Tell us how we can help you..." required></textarea>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit"
                                class="w-full bg-yellow-400 text-gray-900 py-3 px-6 rounded-md hover:bg-yellow-300 transition-colors font-bold text-lg focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:ring-offset-2 focus:ring-offset-[#1E1E1E]">
                            SEND MESSAGE
                        </button>
                    </form>
                </div>

                <!-- Contact Information -->
                <div class="space-y-8">
                    <div class="bg-[#1E1E1E] rounded-xl p-8 border-2 border-yellow-400">
                        <h3 class="text-2xl font-bold mb-6 text-center">GET IN TOUCH</h3>

                        <div class="space-y-6">
                            <!-- Email -->
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-yellow-400 rounded-full flex items-center justify-center flex-shrink-0">
                                    <img src="{{ asset('Images/mail.png') }}" alt="Email" class="w-6 h-6">
                                </div>
                                <div>
                                    <h4 class="font-semibold mb-1">Email Us</h4>
                                    <p class="text-gray-300">support@futurestepjobs.com</p>
                                    <p class="text-gray-300">business@futurestepjobs.com</p>
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-yellow-400 rounded-full flex items-center justify-center flex-shrink-0">
                                    <img src="{{ asset('Images/phone-call.png') }}" alt="Phone" class="w-6 h-6">
                                </div>
                                <div>
                                    <h4 class="font-semibold mb-1">Call Us</h4>
                                    <p class="text-gray-300">+1 (555) 123-4567</p>
                                    <p class="text-gray-300">Mon-Fri, 9AM-6PM EST</p>
                                </div>
                            </div>

                            <!-- Address -->
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-yellow-400 rounded-full flex items-center justify-center flex-shrink-0">
                                    <img src="{{ asset('Images/maps-and-flags.png') }}" alt="Address" class="w-6 h-6">
                                </div>
                                <div>
                                    <h4 class="font-semibold mb-1">Visit Us</h4>
                                    <p class="text-gray-300">123 Business District</p>
                                    <p class="text-gray-300">New York, NY 10001</p>
                                </div>
                            </div>

                            <!-- Response Time -->
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-yellow-400 rounded-full flex items-center justify-center flex-shrink-0">
                                    <img src="{{ asset('Images/thunder.png') }}" alt="Response Time" class="w-6 h-6">
                                </div>
                                <div>
                                    <h4 class="font-semibold mb-1">Response Time</h4>
                                    <p class="text-gray-300">We typically respond within 24 hours</p>
                                    <p class="text-gray-300">Emergency support: 2-4 hours</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Section -->
                    <div class="bg-[#1E1E1E] rounded-xl p-8 border-2 border-yellow-400">
                        <h3 class="text-2xl font-bold mb-6 text-center">FREQUENTLY ASKED QUESTIONS</h3>

                        <div class="space-y-4">
                            <div class="border-b border-gray-600 pb-4">
                                <h4 class="font-semibold mb-2">How do I post a job?</h4>
                                <p class="text-gray-300 text-sm">Sign up for an account, go to "Post a Job", fill in the details, and publish. It's that simple!</p>
                            </div>

                            <div class="border-b border-gray-600 pb-4">
                                <h4 class="font-semibold mb-2">How much does it cost?</h4>
                                <p class="text-gray-300 text-sm">Posting jobs is free. We only charge a small 5-10% fee when you successfully hire a freelancer.</p>
                            </div>

                            <div class="border-b border-gray-600 pb-4">
                                <h4 class="font-semibold mb-2">Is my payment secure?</h4>
                                <p class="text-gray-300 text-sm">Yes! We use industry-standard encryption and secure payment processing to protect your transactions.</p>
                            </div>

                            <div>
                                <h4 class="font-semibold mb-2">Can I cancel my subscription?</h4>
                                <p class="text-gray-300 text-sm">Absolutely! You can cancel anytime from your account settings. No long-term commitments required.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>
