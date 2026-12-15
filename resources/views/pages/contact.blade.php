@extends('layouts.app')

@section('title', 'Contact Us | Trixoiq')

@section('content')
<!-- Hero Section -->
<section class="bg-slate-900 text-white pt-28 pb-24 sm:pt-32 sm:pb-32 lg:pt-36 lg:pb-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold font-manrope leading-tight mb-4 sm:mb-6">
            Let's Discuss Your Project
        </h1>
        <p class="text-base sm:text-xl md:text-2xl text-slate-300 max-w-3xl mx-auto">
            Available for consultations, custom software development, and digital transformation. Let's build something great together.
        </p>
    </div>
</section>

<!-- Contact Section -->
<section class="py-12 sm:py-20 bg-slate-50 dark:bg-slate-950 relative -mt-12 sm:-mt-20 lg:-mt-32 z-10 transition-colors duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8">
            
            <!-- Contact Info Sidebar -->
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white dark:bg-slate-900 rounded-2xl sm:rounded-3xl shadow-xl p-6 sm:p-8 border border-slate-100 dark:border-slate-800 h-full flex flex-col justify-between transition-colors">
                    <div>
                        <h3 class="text-2xl font-bold font-manrope text-slate-800 dark:text-white mb-8">Contact Information</h3>
                        
                        <div class="space-y-6">
                            <!-- Response Promise -->
                            <div class="flex items-start gap-4 p-4 bg-primary/5 dark:bg-primary/10 rounded-xl border border-primary/10 dark:border-primary/20">
                                <div class="w-10 h-10 bg-primary/10 dark:bg-primary/20 rounded-full flex items-center justify-center text-primary shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-800 dark:text-white">Fast Response</h4>
                                    <p class="text-sm text-slate-600 dark:text-slate-300">Usually responds within 24 hours.</p>
                                </div>
                            </div>

                            <a href="mailto:hello@trixoiq.com" class="flex items-center gap-4 group">
                                <div class="w-12 h-12 bg-slate-50 dark:bg-slate-800 group-hover:bg-primary group-hover:text-white transition-colors rounded-full flex items-center justify-center text-slate-600 dark:text-slate-300 shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                </div>
                                <div class="min-w-0">
                                    <h4 class="font-bold text-slate-800 dark:text-white text-sm uppercase tracking-wider">Email</h4>
                                    <span class="text-slate-600 dark:text-slate-300 group-hover:text-primary transition-colors break-all">hello@trixoiq.com</span>
                                </div>
                            </a>

                            <a href="tel:+919305032850" class="flex items-center gap-4 group">
                                <div class="w-12 h-12 bg-slate-50 dark:bg-slate-800 group-hover:bg-primary group-hover:text-white transition-colors rounded-full flex items-center justify-center text-slate-600 dark:text-slate-300 shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-800 dark:text-white text-sm uppercase tracking-wider">Mobile</h4>
                                    <span class="text-slate-600 dark:text-slate-300 group-hover:text-primary transition-colors">+91 93050 32850</span>
                                </div>
                            </a>

                            <a href="https://wa.me/919305032850" target="_blank" rel="noopener noreferrer" class="flex items-center gap-4 group">
                                <div class="w-12 h-12 bg-slate-50 dark:bg-slate-800 group-hover:bg-[#25D366] group-hover:text-white transition-colors rounded-full flex items-center justify-center text-slate-600 dark:text-slate-300 shrink-0">
                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-800 dark:text-white text-sm uppercase tracking-wider">WhatsApp</h4>
                                    <span class="text-slate-600 dark:text-slate-300 group-hover:text-[#25D366] transition-colors">+91 93050 32850</span>
                                </div>
                            </a>

                            <div class="flex items-center gap-4 group">
                                <div class="w-12 h-12 bg-slate-50 dark:bg-slate-800 group-hover:bg-primary group-hover:text-white transition-colors rounded-full flex items-center justify-center text-slate-600 dark:text-slate-300 shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-800 dark:text-white text-sm uppercase tracking-wider">Location</h4>
                                    <span class="text-slate-600 dark:text-slate-300">Noida Sector 62, India</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10 pt-6 border-t border-slate-100 dark:border-slate-800 flex flex-wrap gap-3">
                        <a href="{{ route('estimator') }}" class="flex-1 text-center px-4 py-2.5 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300 text-xs font-bold hover:bg-blue-100 dark:hover:bg-blue-900/60 transition-colors">
                            Cost Estimator
                        </a>
                        <a href="{{ route('portfolio') }}" class="flex-1 text-center px-4 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 text-xs font-bold hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                            Case Studies
                        </a>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="lg:col-span-2">
                <div class="bg-white dark:bg-slate-900 rounded-2xl sm:rounded-3xl shadow-xl p-6 sm:p-8 md:p-12 border border-slate-100 dark:border-slate-800 transition-colors">
                    
                    @if(session('success'))
                    <div class="bg-green-50 dark:bg-green-900/20 text-green-700 dark:text-green-300 p-6 rounded-xl mb-8 flex items-start gap-4 border border-green-100 dark:border-green-800/40">
                        <svg class="w-6 h-6 text-green-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <div>
                            <h4 class="font-bold text-lg mb-1">Success!</h4>
                            <p>{{ session('success') }}</p>
                        </div>
                    </div>
                    @endif

                    <form action="{{ route('contact.submit') }}" method="POST" enctype="multipart/form-data" class="space-y-6 sm:space-y-8">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8">
                            <!-- Name -->
                            <div>
                                <label for="name" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Full Name *</label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}" required 
                                       class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:border-primary focus:ring focus:ring-primary/20 shadow-sm transition-shadow @error('name') border-red-500 @enderror" placeholder="John Doe">
                                @error('name') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Email Address *</label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}" required 
                                       class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:border-primary focus:ring focus:ring-primary/20 shadow-sm transition-shadow @error('email') border-red-500 @enderror" placeholder="john@example.com">
                                @error('email') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <!-- Phone -->
                            <div>
                                <label for="phone" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Phone Number</label>
                                <input type="text" name="phone" id="phone" value="{{ old('phone') }}" 
                                       class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:border-primary focus:ring focus:ring-primary/20 shadow-sm transition-shadow" placeholder="+91 98765 43210">
                                @error('phone') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <!-- Company -->
                            <div>
                                <label for="company" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Business Name</label>
                                <input type="text" name="company" id="company" value="{{ old('company') }}" 
                                       class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:border-primary focus:ring focus:ring-primary/20 shadow-sm transition-shadow" placeholder="Acme Corp">
                                @error('company') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <!-- Project Type -->
                            <div>
                                <label for="project_type" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Project Type</label>
                                <select name="project_type" id="project_type" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:border-primary focus:ring focus:ring-primary/20 shadow-sm transition-shadow">
                                    <option value="">Select project type</option>
                                    <option value="Business Website" @if(old('project_type') == 'Business Website') selected @endif>Business Website</option>
                                    <option value="E-Commerce" @if(old('project_type') == 'E-Commerce') selected @endif>E-Commerce</option>
                                    <option value="CRM" @if(old('project_type') == 'CRM') selected @endif>CRM</option>
                                    <option value="ERP" @if(old('project_type') == 'ERP') selected @endif>ERP</option>
                                    <option value="School System" @if(old('project_type') == 'School System') selected @endif>School System</option>
                                    <option value="SaaS Product" @if(old('project_type') == 'SaaS Product') selected @endif>SaaS Product</option>
                                    <option value="Custom Application" @if(old('project_type') == 'Custom Application') selected @endif>Custom Application</option>
                                </select>
                                @error('project_type') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                            </div>
                            
                            <!-- Budget -->
                            <div>
                                <label for="budget" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Estimated Budget</label>
                                <select name="budget" id="budget" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:border-primary focus:ring focus:ring-primary/20 shadow-sm transition-shadow">
                                    <option value="">Select a range</option>
                                    <option value="Under ₹25,000" @if(old('budget') == 'Under ₹25,000') selected @endif>Under ₹25,000</option>
                                    <option value="₹25k–₹50k" @if(old('budget') == '₹25k–₹50k') selected @endif>₹25k–₹50k</option>
                                    <option value="₹50k–₹1L" @if(old('budget') == '₹50k–₹1L') selected @endif>₹50k–₹1L</option>
                                    <option value="₹1L+" @if(old('budget') == '₹1L+') selected @endif>₹1L+</option>
                                </select>
                                @error('budget') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <!-- Timeline -->
                            <div class="md:col-span-2">
                                <label for="timeline" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Timeline</label>
                                <select name="timeline" id="timeline" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:border-primary focus:ring focus:ring-primary/20 shadow-sm transition-shadow">
                                    <option value="">Select a timeline</option>
                                    <option value="ASAP" @if(old('timeline') == 'ASAP') selected @endif>ASAP</option>
                                    <option value="1 Month" @if(old('timeline') == '1 Month') selected @endif>1 Month</option>
                                    <option value="2–3 Months" @if(old('timeline') == '2–3 Months') selected @endif>2–3 Months</option>
                                    <option value="Flexible" @if(old('timeline') == 'Flexible') selected @endif>Flexible</option>
                                </select>
                                @error('timeline') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <!-- Message -->
                        <div>
                            <label for="message" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Project Description *</label>
                            <textarea name="message" id="message" rows="5" required 
                                      class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:border-primary focus:ring focus:ring-primary/20 shadow-sm transition-shadow @error('message') border-red-500 @enderror" placeholder="Tell us about your project goals, current pain points, and what you hope to achieve...">{{ old('message') }}</textarea>
                            @error('message') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <!-- File Upload -->
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Attach Files (Optional)</label>
                            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-slate-300 dark:border-slate-700 border-dashed rounded-xl hover:border-primary hover:bg-primary/5 dark:hover:bg-primary/10 transition-all bg-slate-50 dark:bg-slate-800/50 group">
                                <div class="space-y-1 text-center">
                                    <svg class="mx-auto h-12 w-12 text-slate-400 group-hover:text-primary transition-colors" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <div class="flex flex-col items-center justify-center text-sm text-slate-600 dark:text-slate-400 gap-1">
                                        <label for="file-upload" class="relative cursor-pointer bg-white dark:bg-slate-800 px-3 py-1.5 rounded-md shadow-sm border border-slate-200 dark:border-slate-700 font-medium text-primary hover:bg-slate-50 dark:hover:bg-slate-700 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-primary">
                                            <span>Upload a file</span>
                                            <input id="file-upload" name="file" type="file" class="sr-only" accept=".pdf,.doc,.docx,.png,.jpg,.jpeg">
                                        </label>
                                        <p class="pl-1 mt-2">or drag and drop</p>
                                    </div>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-2">PDF, DOCX, PNG, JPG up to 10MB</p>
                                    <p id="file-name-display" class="text-sm font-medium text-primary mt-2 hidden"></p>
                                </div>
                            </div>
                            @error('file') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <!-- Submit -->
                        <div class="pt-4 sm:pt-6">
                            <button type="submit" class="w-full bg-primary text-white font-bold py-4 px-8 rounded-xl hover:bg-blue-700 transition-colors shadow-lg shadow-primary/30 text-lg flex justify-center items-center gap-2 group">
                                Get Free Consultation
                                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
    </div>
</section>

<!-- Script to handle file input name display -->
<script>
    document.getElementById('file-upload').addEventListener('change', function(e) {
        var fileName = e.target.files[0] ? e.target.files[0].name : '';
        var display = document.getElementById('file-name-display');
        if(fileName) {
            display.innerText = 'Selected file: ' + fileName;
            display.classList.remove('hidden');
        } else {
            display.classList.add('hidden');
        }
    });
</script>
@endsection