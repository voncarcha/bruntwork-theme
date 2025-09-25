<?php

/**
 * The main template file
 * 
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 */

get_header(); ?>

<!-- Hero Section -->
<section class="relative flex min-h-[900px] w-full justify-center bg-gray-900 bg-hero-grid bg-cover bg-center bg-no-repeat px-[15px]" style="background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.6)), url('<?php echo get_template_directory_uri(); ?>/images/grid.png')">
    <article class="relative z-20 mx-auto flex max-w-[1200px] flex-col items-center justify-center md:gap-[50px] lg:flex-row">
        <section class="md:flex-1 pt-[180px] lg:pt-0">
            <h1 class="hero-text hero-animate mb-[10px] text-[35px] md:text-[60px] font-semibold leading-[1] text-white">
                This is a title for a hero section BruntWork
            </h1>
            <p class="hero-text hero-animate mb-[10px] text-[18px] font-normal leading-[1.4] text-white">
                Proident labore dolor et occaecat anim consequat duis elit sunt fugiat et.
            </p>
            <a href="#contact" class="hero-animate bg-gradient-app hover:bg-gradient-app-hover mt-[30px] flex items-center justify-center h-[50px] rounded-[10px] px-[40px] text-[20px] font-bold text-white max-w-[250px] transition-all duration-300">
                Get in touch
            </a>
        </section>
        <div class="flex max-w-[680px] flex-1 items-center justify-center">
            <img src="<?php echo get_template_directory_uri(); ?>/images/hero-1.png"
                alt="Hero Image"
                class="hero-image h-auto w-full"
                width="780"
                height="686" />
        </div>
    </article>

    <!-- Wave decoration -->
    <div class="absolute bottom-0 left-0 z-10 flex items-center justify-center w-full">
        <img src="<?php echo get_template_directory_uri(); ?>/images/wave.png"
            alt="Wave decoration"
            class="h-auto w-full"
            width="3836"
            height="1480" />
    </div>
</section>

<!-- Brand Section -->
<article class="relative bg-primary px-[15px] pt-[50px] pb-[100px] overflow-hidden">
    <section class="mx-auto max-w-[1200px]">
        <header class="relative flex flex-col items-center justify-center text-center">
            <span class="absolute left-[50%] top-[-30px] translate-x-[-50%]">
                <img src="<?php echo get_template_directory_uri(); ?>/images/brand.svg" alt="Brand Background" class="brand-svg">
            </span>
            <img src="<?php echo get_template_directory_uri(); ?>/images/waveline.svg" alt="Wave Line" class="waveline-svg mb-4">
            <div class="flex flex-col gap-[20px]">
                <h2 class="max-w-[700px] flex-1 text-[40px] font-bold leading-tight text-white">
                    Brands we've worked with
                </h2>
            </div>
        </header>
        <div class="mt-[50px] overflow-hidden" id="brandLogosContainer">
            <ul class="flex items-center gap-[40px] whitespace-nowrap" id="brandLogosTrack">
                <!-- First set of logos -->
                <li class="brand-logo-item flex-shrink-0">
                    <a href="https://netflix.com/" target="_blank" rel="noopener noreferrer" class="brand-logo-link">
                        <img src="https://logos-world.net/wp-content/uploads/2020/04/Netflix-Logo-700x394.png" alt="Netflix" class="brand-logo">
                    </a>
                </li>
                <li class="brand-logo-item flex-shrink-0">
                    <a href="https://spotify.com/" target="_blank" rel="noopener noreferrer" class="brand-logo-link">
                        <img src="https://storage.googleapis.com/pr-newsroom-wp/1/2018/11/Spotify_Logo_CMYK_Green.png" alt="Spotify" class="brand-logo">
                    </a>
                </li>
                <li class="brand-logo-item flex-shrink-0">
                    <a href="https://apple.com/" target="_blank" rel="noopener noreferrer" class="brand-logo-link">
                        <img src="https://www.apple.com/ac/structured-data/images/knowledge_graph_logo.png?202311020207" alt="Apple" class="brand-logo">
                    </a>
                </li>
                <li class="brand-logo-item flex-shrink-0">
                    <a href="https://microsoft.com/" target="_blank" rel="noopener noreferrer" class="brand-logo-link">
                        <img src="https://img-prod-cms-rt-microsoft-com.akamaized.net/cms/api/am/imageFileData/RE1Mu3b?ver=5c31" alt="Microsoft" class="brand-logo">
                    </a>
                </li>
                <li class="brand-logo-item flex-shrink-0">
                    <a href="https://google.com/" target="_blank" rel="noopener noreferrer" class="brand-logo-link">
                        <img src="https://www.google.com/images/branding/googlelogo/2x/googlelogo_color_272x92dp.png" alt="Google" class="brand-logo">
                    </a>
                </li>
                <li class="brand-logo-item flex-shrink-0">
                    <a href="https://github.com/" target="_blank" rel="noopener noreferrer" class="brand-logo-link">
                        <img src="https://github.githubassets.com/assets/GitHub-Mark-ea2971cee799.png" alt="GitHub" class="brand-logo">
                    </a>
                </li>

                <!-- Additional 10 brands -->
                <li class="brand-logo-item flex-shrink-0">
                    <a href="https://amazon.com/" target="_blank" rel="noopener noreferrer" class="brand-logo-link">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/a/a9/Amazon_logo.svg/512px-Amazon_logo.svg.png" alt="Amazon" class="brand-logo">
                    </a>
                </li>
                <li class="brand-logo-item flex-shrink-0">
                    <a href="https://meta.com/" target="_blank" rel="noopener noreferrer" class="brand-logo-link">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/7b/Meta_Platforms_Inc._logo.svg/2560px-Meta_Platforms_Inc._logo.svg.png" alt="Meta" class="brand-logo">
                    </a>
                </li>
                <li class="brand-logo-item flex-shrink-0">
                    <a href="https://tesla.com/" target="_blank" rel="noopener noreferrer" class="brand-logo-link">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/bd/Tesla_Motors.svg/512px-Tesla_Motors.svg.png" alt="Tesla" class="brand-logo">
                    </a>
                </li>
                <li class="brand-logo-item flex-shrink-0">
                    <a href="https://nike.com/" target="_blank" rel="noopener noreferrer" class="brand-logo-link">
                        <img src="https://logos-world.net/wp-content/uploads/2020/04/Nike-Logo-700x394.png" alt="Nike" class="brand-logo">
                    </a>
                </li>
                <li class="brand-logo-item flex-shrink-0">
                    <a href="https://samsung.com/" target="_blank" rel="noopener noreferrer" class="brand-logo-link">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/24/Samsung_Logo.svg/2560px-Samsung_Logo.svg.png" alt="Samsung" class="brand-logo">
                    </a>
                </li>
                <li class="brand-logo-item flex-shrink-0">
                    <a href="https://intel.com/" target="_blank" rel="noopener noreferrer" class="brand-logo-link">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/7d/Intel_logo_%282006-2020%29.svg/2048px-Intel_logo_%282006-2020%29.svg.png" alt="Intel" class="brand-logo">
                    </a>
                </li>
                <li class="brand-logo-item flex-shrink-0">
                    <a href="https://oracle.com/" target="_blank" rel="noopener noreferrer" class="brand-logo-link">
                        <img src="https://logos-world.net/wp-content/uploads/2020/09/Oracle-Logo.png" alt="Oracle" class="brand-logo">
                    </a>
                </li>
                <li class="brand-logo-item flex-shrink-0">
                    <a href="https://ibm.com/" target="_blank" rel="noopener noreferrer" class="brand-logo-link">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/51/IBM_logo.svg/2560px-IBM_logo.svg.png" alt="IBM" class="brand-logo">
                    </a>
                </li>
                <li class="brand-logo-item flex-shrink-0">
                    <a href="https://salesforce.com/" target="_blank" rel="noopener noreferrer" class="brand-logo-link">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/f9/Salesforce.com_logo.svg/2560px-Salesforce.com_logo.svg.png" alt="Salesforce" class="brand-logo">
                    </a>
                </li>

                <!-- Duplicate set for seamless loop -->
                <li class="brand-logo-item flex-shrink-0">
                    <a href="https://netflix.com/" target="_blank" rel="noopener noreferrer" class="brand-logo-link">
                        <img src="https://logos-world.net/wp-content/uploads/2020/04/Netflix-Logo-700x394.png" alt="Netflix" class="brand-logo">
                    </a>
                </li>
                <li class="brand-logo-item flex-shrink-0">
                    <a href="https://spotify.com/" target="_blank" rel="noopener noreferrer" class="brand-logo-link">
                        <img src="https://storage.googleapis.com/pr-newsroom-wp/1/2018/11/Spotify_Logo_CMYK_Green.png" alt="Spotify" class="brand-logo">
                    </a>
                </li>
                <li class="brand-logo-item flex-shrink-0">
                    <a href="https://apple.com/" target="_blank" rel="noopener noreferrer" class="brand-logo-link">
                        <img src="https://www.apple.com/ac/structured-data/images/knowledge_graph_logo.png?202311020207" alt="Apple" class="brand-logo">
                    </a>
                </li>
                <li class="brand-logo-item flex-shrink-0">
                    <a href="https://microsoft.com/" target="_blank" rel="noopener noreferrer" class="brand-logo-link">
                        <img src="https://img-prod-cms-rt-microsoft-com.akamaized.net/cms/api/am/imageFileData/RE1Mu3b?ver=5c31" alt="Microsoft" class="brand-logo">
                    </a>
                </li>
                <li class="brand-logo-item flex-shrink-0">
                    <a href="https://google.com/" target="_blank" rel="noopener noreferrer" class="brand-logo-link">
                        <img src="https://www.google.com/images/branding/googlelogo/2x/googlelogo_color_272x92dp.png" alt="Google" class="brand-logo">
                    </a>
                </li>
                <li class="brand-logo-item flex-shrink-0">
                    <a href="https://github.com/" target="_blank" rel="noopener noreferrer" class="brand-logo-link">
                        <img src="https://github.githubassets.com/assets/GitHub-Mark-ea2971cee799.png" alt="GitHub" class="brand-logo">
                    </a>
                </li>
                <li class="brand-logo-item flex-shrink-0">
                    <a href="https://amazon.com/" target="_blank" rel="noopener noreferrer" class="brand-logo-link">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/a/a9/Amazon_logo.svg/512px-Amazon_logo.svg.png" alt="Amazon" class="brand-logo">
                    </a>
                </li>
                <li class="brand-logo-item flex-shrink-0">
                    <a href="https://meta.com/" target="_blank" rel="noopener noreferrer" class="brand-logo-link">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/7b/Meta_Platforms_Inc._logo.svg/2560px-Meta_Platforms_Inc._logo.svg.png" alt="Meta" class="brand-logo">
                    </a>
                </li>
                <li class="brand-logo-item flex-shrink-0">
                    <a href="https://tesla.com/" target="_blank" rel="noopener noreferrer" class="brand-logo-link">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/bd/Tesla_Motors.svg/512px-Tesla_Motors.svg.png" alt="Tesla" class="brand-logo">
                    </a>
                </li>
                <li class="brand-logo-item flex-shrink-0">
                    <a href="https://nike.com/" target="_blank" rel="noopener noreferrer" class="brand-logo-link">
                        <img src="https://logos-world.net/wp-content/uploads/2020/04/Nike-Logo-700x394.png" alt="Nike" class="brand-logo">
                    </a>
                </li>
                <li class="brand-logo-item flex-shrink-0">
                    <a href="https://samsung.com/" target="_blank" rel="noopener noreferrer" class="brand-logo-link">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/24/Samsung_Logo.svg/2560px-Samsung_Logo.svg.png" alt="Samsung" class="brand-logo">
                    </a>
                </li>
                <li class="brand-logo-item flex-shrink-0">
                    <a href="https://intel.com/" target="_blank" rel="noopener noreferrer" class="brand-logo-link">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/7d/Intel_logo_%282006-2020%29.svg/2048px-Intel_logo_%282006-2020%29.svg.png" alt="Intel" class="brand-logo">
                    </a>
                </li>
                <li class="brand-logo-item flex-shrink-0">
                    <a href="https://oracle.com/" target="_blank" rel="noopener noreferrer" class="brand-logo-link">
                        <img src="https://logos-world.net/wp-content/uploads/2020/09/Oracle-Logo.png" alt="Oracle" class="brand-logo">
                    </a>
                </li>
                <li class="brand-logo-item flex-shrink-0">
                    <a href="https://ibm.com/" target="_blank" rel="noopener noreferrer" class="brand-logo-link">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/51/IBM_logo.svg/2560px-IBM_logo.svg.png" alt="IBM" class="brand-logo">
                    </a>
                </li>
                <li class="brand-logo-item flex-shrink-0">
                    <a href="https://salesforce.com/" target="_blank" rel="noopener noreferrer" class="brand-logo-link">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/f9/Salesforce.com_logo.svg/2560px-Salesforce.com_logo.svg.png" alt="Salesforce" class="brand-logo">
                    </a>
                </li>
            </ul>
        </div>
    </section>
</article>

<!-- About Section -->
<article class="w-full overflow-hidden bg-primary px-[15px] py-[50px]" id="about">
    <section class="mx-auto flex max-w-[1200px] flex-col items-center justify-between gap-[20px] lg:flex-row">
        <header class="relative">
            <span class="absolute left-[-30px] top-[-30px]">
                <img src="<?php echo get_template_directory_uri(); ?>/images/who.svg" alt="Background" class="brand-svg">
            </span>
            <img src="<?php echo get_template_directory_uri(); ?>/images/waveline.svg" alt="Wave Line" class="mb-4">
            <h2 class="about-animate max-w-[700px] text-[40px] font-bold leading-tight text-white font-poppins">
                Who we are
            </h2>

            <p class="about-animate mt-[20px] max-w-[700px] text-[20px] text-white font-poppins">
                Nostrud incididunt elit esse qui velit incididunt consectetur. Enim ipsum enim fugiat reprehenderit consequat consequat. Voluptate minim ullamco non aliqua consequat amet ut. Qui officia sint eiusmod laborum adipisicing labore elit excepteur.
            </p>
            <p class="about-animate mt-[20px] max-w-[700px] text-[20px] text-white font-poppins">
                Aliquip occaecat quis in nostrud. Consequat consequat eu officia adipisicing aliqua labore labore labore adipisicing in est. Duis id officia nulla ullamco aute enim esse dolore.
            </p>
            <p class="about-animate mt-[20px] max-w-[700px] text-[20px] text-white font-poppins">
                Pariatur Lorem do id sit dolor id nisi mollit magna ullamco tempor. Magna est non quis cupidatat reprehenderit aliqua sunt et eiusmod commodo adipisicing. Cupidatat minim proident irure eiusmod occaecat aliqua.
            </p>
        </header>

        <div class="mt-[30px] flex max-w-[480px] items-center justify-center md:mt-0">
            <img src="<?php echo get_template_directory_uri(); ?>/images/hero-2.png"
                alt="About Us"
                class="h-auto w-full object-contain"
                width="1008"
                height="1153" />
        </div>
    </section>
</article>

<!-- Projects Section -->
<article class="bg-primary py-[100px] px-[15px] overflow-hidden" id="projects">
    <section class="mx-auto max-w-[1200px]">
        <header class="relative mb-[50px] flex flex-col items-center justify-center text-center">
            <span class="absolute left-[50%] top-[-30px] translate-x-[-50%]">
                <img src="<?php echo get_template_directory_uri(); ?>/images/projects.svg" alt="Projects Background" class="brand-svg">
            </span>
            <img src="<?php echo get_template_directory_uri(); ?>/images/waveline.svg" alt="Wave Line" class="mb-4">
            <section class="flex flex-col gap-[20px]">
                <h2 class="projects-animate max-w-[700px] flex-1 text-[40px] font-bold leading-tight text-white font-poppins">
                    Checkout our Recently<br>
                    Completed Projects
                </h2>
            </section>
        </header>
        <ul class="mb-[40px] grid grid-cols-1 md:grid-cols-2 gap-[20px]" id="projectGrid">
            <!-- Project 1: Jello Studios -->
            <li class="projects-animate group relative project-item">
                <section class="relative overflow-hidden rounded-[15px] bg-neutral-700">
                    <div class="block rounded-[15px]">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/bg-proj-jello.png"
                            alt="Jello Studios"
                            class="w-full h-auto object-cover"
                            width="600"
                            height="600">
                    </div>
                    <aside class="absolute left-[50%] top-[50%] z-10 w-full max-w-[500px] translate-x-[-50%] translate-y-[-50%]">
                        <a href="https://jello-studios.com/"
                            target="_blank"
                            rel="noopener noreferrer"
                            title="Visit Site"
                            aria-label="Visit Site"
                            class="hover:bg-gradient-app-hover bg-gradient-app mx-auto flex w-[280px] md:w-[350px] items-center justify-center gap-[10px] rounded-full px-[40px] py-[20px] text-center text-white transition-all duration-300">
                            <span class="text-[20px] font-bold font-poppins">Jello Studios</span>
                            <img src="<?php echo get_template_directory_uri(); ?>/images/icon-arrow.svg" alt="Arrow" class="w-[25px] h-[25px]">
                        </a>
                    </aside>
                    <div class="absolute bottom-0 left-0 h-full w-full rounded-[15px] bg-black opacity-80 group-hover:opacity-30 transition-opacity duration-300"></div>
                </section>
            </li>

            <!-- Project 2: Menelaou Law -->
            <li class="projects-animate group relative project-item">
                <section class="relative overflow-hidden rounded-[15px] bg-neutral-700">
                    <div class="block rounded-[15px]">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/bg-proj-law.png"
                            alt="Menelaou Law"
                            class="w-full h-auto object-cover"
                            width="600"
                            height="600">
                    </div>
                    <aside class="absolute left-[50%] top-[50%] z-10 w-full max-w-[500px] translate-x-[-50%] translate-y-[-50%]">
                        <a href="https://menelaou-law.com/"
                            target="_blank"
                            rel="noopener noreferrer"
                            title="Visit Site"
                            aria-label="Visit Site"
                            class="hover:bg-gradient-app-hover bg-gradient-app mx-auto flex w-[280px] md:w-[350px] items-center justify-center gap-[10px] rounded-full px-[40px] py-[20px] text-center text-white transition-all duration-300">
                            <span class="text-[20px] font-bold font-poppins">Menelaou Law</span>
                            <img src="<?php echo get_template_directory_uri(); ?>/images/icon-arrow.svg" alt="Arrow" class="w-[25px] h-[25px]">
                        </a>
                    </aside>
                    <div class="absolute bottom-0 left-0 h-full w-full rounded-[15px] bg-black opacity-80 group-hover:opacity-30 transition-opacity duration-300"></div>
                </section>
            </li>

            <!-- Project 3: PHP Global (Hidden by default) -->
            <li class="projects-animate group relative project-item hidden additional-project">
                <section class="relative overflow-hidden rounded-[15px] bg-neutral-700">
                    <div class="block rounded-[15px]">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/bg-proj-php.png"
                            alt="PHP Global"
                            class="w-full h-auto object-cover"
                            width="600"
                            height="600">
                    </div>
                    <aside class="absolute left-[50%] top-[50%] z-10 w-full max-w-[500px] translate-x-[-50%] translate-y-[-50%]">
                        <a href="https://php.je/"
                            target="_blank"
                            rel="noopener noreferrer"
                            title="Visit Site"
                            aria-label="Visit Site"
                            class="hover:bg-gradient-app-hover bg-gradient-app mx-auto flex w-[280px] md:w-[350px] items-center justify-center gap-[10px] rounded-full px-[40px] py-[20px] text-center text-white transition-all duration-300">
                            <span class="text-[20px] font-bold font-poppins">PHP Global</span>
                            <img src="<?php echo get_template_directory_uri(); ?>/images/icon-arrow.svg" alt="Arrow" class="w-[25px] h-[25px]">
                        </a>
                    </aside>
                    <div class="absolute bottom-0 left-0 h-full w-full rounded-[15px] bg-black opacity-80 group-hover:opacity-30 transition-opacity duration-300"></div>
                </section>
            </li>

            <!-- Project 4: Amber Digital (Hidden by default) -->
            <li class="projects-animate group relative project-item hidden additional-project">
                <section class="relative overflow-hidden rounded-[15px] bg-neutral-700">
                    <div class="block rounded-[15px]">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/bg-proj-amber.png"
                            alt="Amber Digital"
                            class="w-full h-auto object-cover"
                            width="600"
                            height="600">
                    </div>
                    <aside class="absolute left-[50%] top-[50%] z-10 w-full max-w-[500px] translate-x-[-50%] translate-y-[-50%]">
                        <a href="https://amberdigital.io/"
                            target="_blank"
                            rel="noopener noreferrer"
                            title="Visit Site"
                            aria-label="Visit Site"
                            class="hover:bg-gradient-app-hover bg-gradient-app mx-auto flex w-[280px] md:w-[350px] items-center justify-center gap-[10px] rounded-full px-[40px] py-[20px] text-center text-white transition-all duration-300">
                            <span class="text-[20px] font-bold font-poppins">Amber Digital</span>
                            <img src="<?php echo get_template_directory_uri(); ?>/images/icon-arrow.svg" alt="Arrow" class="w-[25px] h-[25px]">
                        </a>
                    </aside>
                    <div class="absolute bottom-0 left-0 h-full w-full rounded-[15px] bg-black opacity-80 group-hover:opacity-30 transition-opacity duration-300"></div>
                </section>
            </li>

            <!-- Project 5: Beanstalk Ventures (Hidden by default) -->
            <li class="projects-animate group relative project-item hidden additional-project">
                <section class="relative overflow-hidden rounded-[15px] bg-neutral-700">
                    <div class="block rounded-[15px]">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/bg-proj-beanstalk.png"
                            alt="Beanstalk Ventures"
                            class="w-full h-auto object-cover"
                            width="600"
                            height="600">
                    </div>
                    <aside class="absolute left-[50%] top-[50%] z-10 w-full max-w-[500px] translate-x-[-50%] translate-y-[-50%]">
                        <a href="https://beanstalkventures.ltd/"
                            target="_blank"
                            rel="noopener noreferrer"
                            title="Visit Site"
                            aria-label="Visit Site"
                            class="hover:bg-gradient-app-hover bg-gradient-app mx-auto flex w-[280px] md:w-[350px] items-center justify-center gap-[10px] rounded-full px-[40px] py-[20px] text-center text-white transition-all duration-300">
                            <span class="text-[20px] font-bold font-poppins">Beanstalk Ventures</span>
                            <img src="<?php echo get_template_directory_uri(); ?>/images/icon-arrow.svg" alt="Arrow" class="w-[25px] h-[25px]">
                        </a>
                    </aside>
                    <div class="absolute bottom-0 left-0 h-full w-full rounded-[15px] bg-black opacity-80 group-hover:opacity-30 transition-opacity duration-300"></div>
                </section>
            </li>

            <!-- Project 6: Traffic Tub (Hidden by default) -->
            <li class="projects-animate group relative project-item hidden additional-project">
                <section class="relative overflow-hidden rounded-[15px] bg-neutral-700">
                    <div class="block rounded-[15px]">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/bg-proj-traffictub.png"
                            alt="Traffic Tub"
                            class="w-full h-auto object-cover"
                            width="600"
                            height="600">
                    </div>
                    <aside class="absolute left-[50%] top-[50%] z-10 w-full max-w-[500px] translate-x-[-50%] translate-y-[-50%]">
                        <a href="https://ttub.hodl.limited/"
                            target="_blank"
                            rel="noopener noreferrer"
                            title="Visit Site"
                            aria-label="Visit Site"
                            class="hover:bg-gradient-app-hover bg-gradient-app mx-auto flex w-[280px] md:w-[350px] items-center justify-center gap-[10px] rounded-full px-[40px] py-[20px] text-center text-white transition-all duration-300">
                            <span class="text-[20px] font-bold font-poppins">Traffic Tub</span>
                            <img src="<?php echo get_template_directory_uri(); ?>/images/icon-arrow.svg" alt="Arrow" class="w-[25px] h-[25px]">
                        </a>
                    </aside>
                    <div class="absolute bottom-0 left-0 h-full w-full rounded-[15px] bg-black opacity-80 group-hover:opacity-30 transition-opacity duration-300"></div>
                </section>
            </li>
        </ul>

        <div class="flex justify-center" id="showMoreContainer">
            <button id="showMoreBtn"
                class="bg-gradient-app hover:bg-gradient-app-hover h-[50px] rounded-[10px] px-[40px] text-[20px] font-bold text-white font-poppins transition-all duration-300">
                Show More
            </button>
        </div>
    </section>
</article>

<!-- Services Section -->
<article class="overflow-hidden bg-primary py-[50px] md:py-[100px]" id="services">
    <section class="mx-auto max-w-[1200px]">
        <header class="relative mb-[50px] flex flex-col items-center justify-center text-center">
            <span class="absolute left-[50%] top-[-30px] translate-x-[-50%]">
                <img src="<?php echo get_template_directory_uri(); ?>/images/services.svg" alt="Services Background" class="brand-svg">
            </span>
            <img src="<?php echo get_template_directory_uri(); ?>/images/waveline.svg" alt="Wave Line" class="mb-4">
            <section class="flex flex-col gap-[20px]">
                <h2 class="services-animate max-w-[700px] flex-1 text-[40px] font-bold leading-tight text-white font-poppins">
                    How we work
                </h2>
            </section>
        </header>
        <section class="flex flex-col gap-[50px] pt-[50px] lg:flex-row">
            <aside class="flex-1">
                <div class="flex items-center justify-center">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/services.png"
                        alt="Services"
                        class="w-full h-auto max-w-[500px] object-contain"
                        width="500"
                        height="500">
                </div>
            </aside>
            <ul class="flex-1 px-[15px] text-center md:text-left">
                <!-- Service 1: Web Strategy & Planning -->
                <li class="services-animate mb-[20px] flex flex-col items-center gap-[10px] rounded-lg bg-[#292738] px-[30px] py-[25px] md:flex-row md:gap-[30px] transition-all duration-300 hover:bg-[#333445]">
                    <div class="block">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/service-icon-2.png"
                            alt="Web Strategy & Planning"
                            class="w-[40px] h-[40px] object-contain"
                            width="40"
                            height="40">
                    </div>
                    <div class="flex-1">
                        <h3 class="mb-[8px] text-lg font-semibold text-white font-poppins">
                            Web Strategy & Planning
                        </h3>
                        <p class="text-sm text-gray-300 font-poppins">
                            We map out your goals, audience, and functionality to build a roadmap that sets your site up for success.
                        </p>
                    </div>
                </li>

                <!-- Service 2: Branding & Identity -->
                <li class="services-animate mb-[20px] flex flex-col items-center gap-[10px] rounded-lg bg-[#292738] px-[30px] py-[25px] md:flex-row md:gap-[30px] transition-all duration-300 hover:bg-[#333445]">
                    <div class="block">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/service-icon-1.png"
                            alt="Branding & Identity"
                            class="w-[40px] h-[40px] object-contain"
                            width="40"
                            height="40">
                    </div>
                    <div class="flex-1">
                        <h3 class="mb-[8px] text-lg font-semibold text-white font-poppins">
                            Branding & Identity
                        </h3>
                        <p class="text-sm text-gray-300 font-poppins">
                            We craft a visual identity that reflects your brand's personality — from logos to tone, colors to consistency.
                        </p>
                    </div>
                </li>

                <!-- Service 3: Web Design & Development -->
                <li class="services-animate mb-[20px] flex flex-col items-center gap-[10px] rounded-lg bg-[#292738] px-[30px] py-[25px] md:flex-row md:gap-[30px] transition-all duration-300 hover:bg-[#333445]">
                    <div class="block">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/service-icon-5.png"
                            alt="Web Design & Development"
                            class="w-[40px] h-[40px] object-contain"
                            width="40"
                            height="40">
                    </div>
                    <div class="flex-1">
                        <h3 class="mb-[8px] text-lg font-semibold text-white font-poppins">
                            Web Design & Development
                        </h3>
                        <p class="text-sm text-gray-300 font-poppins">
                            We design sleek, responsive websites and bring them to life with clean, scalable code.
                        </p>
                    </div>
                </li>

                <!-- Service 4: Launch & Maintenance -->
                <li class="services-animate mb-[20px] flex flex-col items-center gap-[10px] rounded-lg bg-[#292738] px-[30px] py-[25px] md:flex-row md:gap-[30px] transition-all duration-300 hover:bg-[#333445]">
                    <div class="block">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/service-icon-4.png"
                            alt="Launch & Maintenance"
                            class="w-[40px] h-[40px] object-contain"
                            width="40"
                            height="40">
                    </div>
                    <div class="flex-1">
                        <h3 class="mb-[8px] text-lg font-semibold text-white font-poppins">
                            Launch & Maintenance
                        </h3>
                        <p class="text-sm text-gray-300 font-poppins">
                            From go-live to ongoing support, we ensure your site stays fast, secure, and up to date.
                        </p>
                    </div>
                </li>
            </ul>
        </section>
    </section>
</article>

<!-- Contact Section -->
<article class="relative w-full bg-primary px-[15px] py-[50px] overflow-hidden" id="contact">
    <section class="mx-auto flex max-w-[1200px] flex-col justify-between lg:flex-row">
        <header class="relative max-w-[500px]">
            <span class="absolute left-[-30px] top-[-30px]">
                <img src="<?php echo get_template_directory_uri(); ?>/images/contact.svg" alt="Contact Background" class="brand-svg">
            </span>
            <img src="<?php echo get_template_directory_uri(); ?>/images/waveline.svg" alt="Wave Line" class="mb-4">
            <h2 class="contact-animate max-w-[700px] text-[40px] font-bold leading-tight text-white font-poppins">
                Ready to Work Together?
            </h2>
            <p class="contact-animate mt-[20px] max-w-[700px] text-[20px] text-white font-poppins">
                Send us a message and we will get back to you as soon as possible.
            </p>
        </header>
        <aside class="contact-animate mb-[50px] mt-[30px] w-full max-w-[500px] lg:mt-0">
            <form id="contactForm" class="flex flex-col gap-[20px]">
                <!-- Full Name Field -->
                <div class="form-field">
                    <input type="text"
                        name="name"
                        id="name"
                        placeholder="*Full Name"
                        required
                        class="w-full h-[50px] px-[20px] rounded-[10px] border-0 bg-white text-black font-poppins text-[16px] focus:outline-none focus:ring-2 focus:ring-app_400">
                    <span class="error-message text-red-400 text-sm hidden">Full name is required</span>
                </div>

                <!-- Email Field -->
                <div class="form-field">
                    <input type="email"
                        name="email"
                        id="email"
                        placeholder="*Email"
                        required
                        class="w-full h-[50px] px-[20px] rounded-[10px] border-0 bg-white text-black font-poppins text-[16px] focus:outline-none focus:ring-2 focus:ring-app_400">
                    <span class="error-message text-red-400 text-sm hidden">Valid email is required</span>
                </div>

                <!-- Message Field -->
                <div class="form-field">
                    <textarea name="message"
                        id="message"
                        placeholder="*Message"
                        required
                        rows="5"
                        class="w-full px-[20px] py-[15px] rounded-[10px] border-0 bg-white text-black font-poppins text-[16px] resize-none focus:outline-none focus:ring-2 focus:ring-app_400"></textarea>
                    <span class="error-message text-red-400 text-sm hidden">Message is required</span>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                    id="submitBtn"
                    class="bg-gradient-app hover:bg-gradient-app-hover h-[50px] rounded-[10px] text-[20px] font-bold text-white font-poppins transition-all duration-300 cursor-pointer">
                    Send
                </button>
            </form>
        </aside>
    </section>

    <!-- Thank You Modal -->
    <section id="thankyouModal"
        class="fixed left-[50%] top-[50%] z-50 flex h-[500px] w-full max-w-[500px] translate-x-[-50%] translate-y-[-50%] items-center justify-center rounded-[30px] bg-slate-700 text-white hidden">
        <div class="text-center p-[30px]">
            <div class="mb-[20px] flex items-center justify-center">
                <img src="<?php echo get_template_directory_uri(); ?>/images/icon-thankyou.png"
                    alt="Thank You"
                    class="w-[200px] h-[200px] object-contain"
                    width="200"
                    height="200">
            </div>
            <h3 class="text-[26px] font-bold font-poppins">Thank you for contacting us!</h3>
            <p class="mb-[30px] mt-[10px] text-[20px] font-poppins">
                We will get back to you as soon as possible.
            </p>
            <button id="closeModal"
                class="bg-gradient-app hover:bg-gradient-app-hover h-[50px] w-[200px] rounded-[10px] text-[20px] font-bold text-white font-poppins transition-all duration-300">
                Close
            </button>
        </div>
    </section>

    <!-- Modal Overlay -->
    <div id="modalOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden"></div>
</article>

<?php get_footer(); ?>