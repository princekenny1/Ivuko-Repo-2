#!/bin/bash

# Ivuko Project - Git Initialization Script
# This script initializes git repository for the project

set -e  # Exit on error

echo "🎨 Ivuko Project - Git Initialization"
echo "======================================"
echo ""

# Check if git is installed
if ! command -v git &> /dev/null; then
    echo "❌ Git is not installed. Please install Git first."
    exit 1
fi

# Check if already a git repo
if [ -d .git ]; then
    echo "⚠️  Git repository already exists."
    read -p "Do you want to reinitialize? (y/N): " -n 1 -r
    echo
    if [[ ! $REPLY =~ ^[Yy]$ ]]; then
        echo "✅ Skipping git initialization."
        exit 0
    fi
    rm -rf .git
fi

# Initialize git
echo "📦 Initializing git repository..."
git init

# Add all files
echo "📝 Adding files to git..."
git add .

# Create initial commit
echo "💾 Creating initial commit..."
git commit -m "Initial commit: Ivuko project setup

- Docker Compose environment (WordPress, MySQL, phpMyAdmin)
- Custom Ivuko theme with Nancarrow-inspired design
- Venues custom post type
- Responsive navigation and layouts
- Complete design system documentation
- Plugin installation guides
- Ready for development

🤖 Generated with Claude Code"

echo ""
echo "✅ Git repository initialized successfully!"
echo ""
echo "Next steps:"
echo "1. Create a GitHub repository"
echo "2. Add remote: git remote add origin <your-repo-url>"
echo "3. Push: git push -u origin main"
echo ""
echo "Or start developing locally:"
echo "  docker-compose up -d"
echo "  Open http://localhost:8000"
echo ""
