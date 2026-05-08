<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BlogPost;
use App\Models\BlogCategory;
use App\Models\User;

class BlogPostSeeder extends Seeder
{
    public function run(): void
    {
        $categoryIds = BlogCategory::pluck('id')->toArray();
        $userId = User::first()?->id ?? 1;

        $posts = [
            [
                'title' => '10 Best Practices for Modern Web Development in 2025',
                'slug' => '10-best-practices-modern-web-development',
                'content' => 'Web development is constantly evolving, and staying up-to-date with best practices is essential for building maintainable, scalable applications. In this article, we explore the top 10 best practices that every web developer should follow in 2025.\n\n1. Use Component-Based Architecture\nBreaking your UI into reusable components makes your code more maintainable and easier to test.\n\n2. Implement Proper Error Handling\nAlways anticipate what could go wrong and handle errors gracefully to provide a better user experience.\n\n3. Optimize for Performance\nUse lazy loading, code splitting, and caching to ensure your applications load quickly.\n\n4. Follow Accessibility Standards\nMake your applications usable by everyone by following WCAG guidelines.\n\n5. Write Clean, Readable Code\nUse consistent naming conventions, add meaningful comments, and follow established coding standards.',
                'image' => null,
                'user_id' => $userId,
                'category_id' => $categoryIds[0] ?? 1,
                'status' => 'published',
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Building Cross-Platform Mobile Apps with Flutter',
                'slug' => 'building-cross-platform-mobile-apps-flutter',
                'content' => 'Flutter has become one of the most popular frameworks for building cross-platform mobile applications. Developed by Google, it allows developers to create beautiful, natively compiled applications from a single codebase.\n\nWhy Choose Flutter?\n- Hot Reload for fast development\n- Beautiful widgets out of the box\n- Native performance\n- Growing community and ecosystem\n\nIn this guide, we will walk through setting up your first Flutter project, understanding the widget tree, and deploying to both iOS and Android.',
                'image' => null,
                'user_id' => $userId,
                'category_id' => $categoryIds[1] ?? 2,
                'status' => 'published',
                'published_at' => now()->subDays(10),
            ],
            [
                'title' => 'The Importance of User Research in UX Design',
                'slug' => 'importance-user-research-ux-design',
                'content' => 'User research is the foundation of great UX design. Without understanding your users, their needs, and their behaviors, you risk creating products that miss the mark.\n\nTypes of User Research:\n- Interviews: One-on-one conversations to understand user motivations\n- Surveys: Collect quantitative data from a larger audience\n- Usability Testing: Observe users interacting with your product\n- Analytics: Analyze user behavior data from your application\n\nBy incorporating user research into your design process, you can make informed decisions that lead to better user experiences and business outcomes.',
                'image' => null,
                'user_id' => $userId,
                'category_id' => $categoryIds[2] ?? 3,
                'status' => 'published',
                'published_at' => now()->subDays(15),
            ],
            [
                'title' => 'Getting Started with Docker for Web Developers',
                'slug' => 'getting-started-docker-web-developers',
                'content' => 'Docker has revolutionized how we develop, ship, and run applications. By containerizing your applications, you can ensure they run consistently across different environments.\n\nWhat is Docker?\nDocker is a platform that uses OS-level virtualization to deliver software in packages called containers.\n\nKey Benefits:\n- Consistent development and production environments\n- Easy scaling and deployment\n- Isolation between applications\n- Version control for your infrastructure\n\nIn this tutorial, we will cover Docker basics, creating Dockerfiles, and docker-compose for multi-container applications.',
                'image' => null,
                'user_id' => $userId,
                'category_id' => $categoryIds[3] ?? 4,
                'status' => 'published',
                'published_at' => now()->subDays(20),
            ],
            [
                'title' => 'How to Build a Successful Digital Transformation Strategy',
                'slug' => 'build-successful-digital-transformation-strategy',
                'content' => 'Digital transformation is not just about adopting new technologies—it is about fundamentally changing how your business operates and delivers value to customers.\n\nSteps to a Successful Strategy:\n1. Assess your current state\n2. Define clear objectives\n3. Choose the right technologies\n4. Train your team\n5. Implement in phases\n6. Measure and iterate\n\nRemember, digital transformation is a journey, not a destination. Start small, learn fast, and scale what works.',
                'image' => null,
                'user_id' => $userId,
                'category_id' => $categoryIds[4] ?? 5,
                'status' => 'published',
                'published_at' => now()->subDays(25),
            ],
            [
                'title' => 'Laravel 13: What is New and Exciting',
                'slug' => 'laravel-13-what-is-new',
                'content' => 'Laravel continues to be one of the most popular PHP frameworks, and version 13 brings several exciting features and improvements.\n\nNew Features:\n- Improved performance with optimized routing\n- Enhanced queue system for better background job handling\n- New validation rules\n- Better database migration tools\n- Updated testing utilities\n\nWhether you are a seasoned Laravel developer or just starting, these improvements will make your development experience smoother and more productive.',
                'image' => null,
                'user_id' => $userId,
                'category_id' => $categoryIds[0] ?? 1,
                'status' => 'published',
                'published_at' => now()->subDays(30),
            ],
            [
                'title' => 'React Native vs Flutter: Which One to Choose in 2025',
                'slug' => 'react-native-vs-flutter-2025',
                'content' => 'Choosing between React Native and Flutter is one of the most common decisions mobile developers face. Both frameworks offer excellent cross-platform capabilities, but they have different strengths.\n\nReact Native:\n- Uses JavaScript/TypeScript\n- Large ecosystem and community\n- Backed by Meta\n- Great for web developers transitioning to mobile\n\nFlutter:\n- Uses Dart language\n- Consistent UI across platforms\n- Hot reload for rapid development\n- Backed by Google\n\nThe best choice depends on your team skills, project requirements, and long-term goals.',
                'image' => null,
                'user_id' => $userId,
                'category_id' => $categoryIds[1] ?? 2,
                'status' => 'published',
                'published_at' => now()->subDays(35),
            ],
            [
                'title' => 'Design Systems: Building Consistent User Interfaces',
                'slug' => 'design-systems-consistent-user-interfaces',
                'content' => 'A design system is a collection of reusable components, guided by clear standards, that can be assembled to build any number of applications.\n\nWhy Use a Design System?\n- Consistency across products\n- Faster development\n- Easier onboarding for new team members\n- Better collaboration between design and development\n\nKey Components:\n- Color palette and typography\n- Button and form components\n- Layout grids and spacing\n- Icon libraries\n- Documentation and guidelines',
                'image' => null,
                'user_id' => $userId,
                'category_id' => $categoryIds[2] ?? 3,
                'status' => 'published',
                'published_at' => now()->subDays(40),
            ],
            [
                'title' => 'CI/CD Pipeline Best Practices for Modern Applications',
                'slug' => 'cicd-pipeline-best-practices',
                'content' => 'Continuous Integration and Continuous Deployment (CI/CD) are essential practices for modern software development teams.\n\nBest Practices:\n1. Automate everything you can\n2. Keep builds fast\n3. Test in production-like environments\n4. Use feature flags for safe deployments\n5. Monitor deployments with rollback capabilities\n\nA well-designed CI/CD pipeline reduces bugs, speeds up releases, and gives your team confidence to ship changes frequently.',
                'image' => null,
                'user_id' => $userId,
                'category_id' => $categoryIds[3] ?? 4,
                'status' => 'published',
                'published_at' => now()->subDays(45),
            ],
            [
                'title' => 'The Future of AI in Software Development',
                'slug' => 'future-ai-software-development',
                'content' => 'Artificial Intelligence is transforming how we write, test, and deploy software. From AI-powered code completion to automated testing, the impact is already being felt across the industry.\n\nCurrent AI Applications:\n- Code generation and completion\n- Automated code review\n- Bug detection and fixing\n- Test case generation\n- Documentation assistance\n\nWhile AI is a powerful tool, it is important to remember that it augments human developers rather than replacing them. The future belongs to developers who know how to work effectively with AI tools.',
                'image' => null,
                'user_id' => $userId,
                'category_id' => $categoryIds[4] ?? 5,
                'status' => 'published',
                'published_at' => now()->subDays(50),
            ],
            [
                'title' => 'Securing Your Web Applications: A Comprehensive Guide',
                'slug' => 'securing-web-applications-guide',
                'content' => 'Web application security is more important than ever. With increasing cyber threats, developers must take proactive steps to protect their applications and user data.\n\nEssential Security Practices:\n- Input validation and sanitization\n- Use HTTPS everywhere\n- Implement proper authentication and authorization\n- Keep dependencies updated\n- Regular security audits\n- Use security headers\n- Implement rate limiting\n\nSecurity is not a one-time task but an ongoing process. Stay informed about new threats and regularly review your security measures.',
                'image' => null,
                'user_id' => $userId,
                'category_id' => $categoryIds[0] ?? 1,
                'status' => 'published',
                'published_at' => now()->subDays(55),
            ],
            [
                'title' => 'Microservices Architecture: When and How to Use It',
                'slug' => 'microservices-architecture-guide',
                'content' => 'Microservices architecture has become popular for building large-scale applications, but it is not always the right choice.\n\nWhen to Use Microservices:\n- Large, complex applications\n- Multiple independent teams\n- Need for independent scaling\n- Different technology requirements per service\n\nWhen to Avoid:\n- Small applications\n- Limited team resources\n- Tight deadlines\n\nIf you decide to go with microservices, plan your service boundaries carefully, implement proper communication patterns, and invest in monitoring and observability.',
                'image' => null,
                'user_id' => $userId,
                'category_id' => $categoryIds[3] ?? 4,
                'status' => 'published',
                'published_at' => now()->subDays(60),
            ],
        ];

        foreach ($posts as $post) {
            BlogPost::create($post);
        }
    }
}
