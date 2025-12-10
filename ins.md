## Technical Interview Assignment

Mission: Build a PHP application using agentic coding practices to demonstrate modern development workflows.

### Learning Phase

    Master one AI development tool: Claude Code, Gemini CLI, Codex CLI, or something very similar
    Think in prompts rather than manual coding. Collaborate with AI on architecture—guide decisions, don't just accept suggestions
    Note: This isn't copy-pasting from ChatGPT—agentic tools write code directly into your project

### Planning

    Choose a project that genuinely interests you and requires background processing (e.g., upload processing, notifications, data imports). Use any PHP framework (Laravel, Symfony, etc.) and ensure clear use cases for queued jobs

### Build
    Use agentic AI tools for code generation, setup, architecture, testing, and debugging
    Design around meaningful background job processing
    Work conversationally with AI: propose solutions, evaluate trade-offs, make informed decisions
    Understand every architectural choice, you're the decision-maker, AI is your collaborator

### Submission

    GitHub repository with completed application
    README covering:
        Chosen AI tool and setup
        Development approach and architectural decisions
        Key discoveries

### Be ready to discuss and justify:

    Application choice and how it showcases queued jobs
    Architectural decisions you made (with AI input)
    Effective prompting techniques
    When AI excelled vs. when you intervened
    Why you built it the way you did and be able to defend your choices
    Live coding with AI assistance

Goal: Arrive confident in agentic coding, understanding your codebase deeply, and ready to demonstrate collaborative decision-making. We are interested in seeing your process and how you adapt to using AI as a development partner.

## Idea

Web scraper price comparison tool with background job processing for fetching and updating prices from multiple e-commerce sites
    - Amazon
    - eBay
    - Facebook Marketplace
    - Temu
    
Users can compare prices of one product across different platforms

Price graphs are generated to show price trends over time

How it works:
    - User inputs a product name or URL
    - Background jobs fetch prices from selected e-commerce sites
    - For each site:
        - A job is queued to scrape description from the product page
        - Gemini extracts the price, availability, condition from the HTML, and embedding vector (for similarity search)
        - Data is stored in a database
    - Once all jobs complete, user is notified (via web push notifications) and can view comparison results and price trends