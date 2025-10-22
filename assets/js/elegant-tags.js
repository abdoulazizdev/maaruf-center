/**
 * Elegant Tags Page JavaScript
 * Handles search, filtering, and view switching functionality
 */

document.addEventListener('DOMContentLoaded', function() {
    // DOM Elements
    const searchInput = document.getElementById('tag-search');
    const sortSelect = document.getElementById('sort-tags');
    const viewToggles = document.querySelectorAll('.view-toggle');
    const tagsGrid = document.getElementById('tags-grid');
    const tagsCloud = document.getElementById('tags-cloud');
    const tagCards = document.querySelectorAll('.tag-card');
    const cloudTags = document.querySelectorAll('.cloud-tag');
    
    // State
    let currentView = 'grid';
    let searchTerm = '';
    let sortBy = 'name';
    
    // Initialize
    init();
    
    function init() {
        // Set initial view
        setActiveView('grid');
        
        // Add event listeners
        if (searchInput) {
            searchInput.addEventListener('input', handleSearch);
        }
        
        if (sortSelect) {
            sortSelect.addEventListener('change', handleSort);
        }
        
        viewToggles.forEach(toggle => {
            toggle.addEventListener('click', handleViewToggle);
        });
        
        // Add heart animation to tag actions
        const tagActions = document.querySelectorAll('.tag-action');
        tagActions.forEach(action => {
            action.addEventListener('click', handleTagAction);
        });
        
        // Add search highlighting
        addSearchHighlighting();
        
        // Initialize animations
        initAnimations();
    }
    
    function handleSearch(e) {
        searchTerm = e.target.value.toLowerCase();
        filterTags();
    }
    
    function handleSort(e) {
        sortBy = e.target.value;
        sortTags();
    }
    
    function handleViewToggle(e) {
        const view = e.currentTarget.dataset.view;
        setActiveView(view);
    }
    
    function handleTagAction(e) {
        e.preventDefault();
        const button = e.currentTarget;
        
        // Add heart animation
        button.classList.add('liked');
        
        // Create floating heart
        createFloatingHeart(button);
        
        // Remove class after animation
        setTimeout(() => {
            button.classList.remove('liked');
        }, 600);
    }
    
    function setActiveView(view) {
        currentView = view;
        
        // Update toggle buttons
        viewToggles.forEach(toggle => {
            if (toggle.dataset.view === view) {
                toggle.classList.add('active');
            } else {
                toggle.classList.remove('active');
            }
        });
        
        // Update views
        if (view === 'grid') {
            tagsGrid.classList.add('active');
            tagsCloud.classList.remove('active');
        } else {
            tagsGrid.classList.remove('active');
            tagsCloud.classList.add('active');
        }
    }
    
    function filterTags() {
        const tags = currentView === 'grid' ? tagCards : cloudTags;
        
        tags.forEach(tag => {
            const tagName = tag.dataset.tag ? tag.dataset.tag.toLowerCase() : tag.textContent.toLowerCase();
            const matches = tagName.includes(searchTerm);
            
            if (matches) {
                tag.style.display = currentView === 'grid' ? 'block' : 'inline-block';
                tag.classList.add('search-match');
            } else {
                tag.style.display = 'none';
                tag.classList.remove('search-match');
            }
        });
        
        // Update search highlighting
        updateSearchHighlighting();
    }
    
    function sortTags() {
        const container = currentView === 'grid' ? tagsGrid : tagsCloud.querySelector('.cloud-wrapper');
        const tags = Array.from(container.children);
        
        tags.sort((a, b) => {
            switch (sortBy) {
                case 'name':
                    const nameA = a.dataset.tag || a.textContent;
                    const nameB = b.dataset.tag || b.textContent;
                    return nameA.localeCompare(nameB);
                    
                case 'count':
                    const countA = parseInt(a.dataset.count) || 0;
                    const countB = parseInt(b.dataset.count) || 0;
                    return countB - countA;
                    
                case 'recent':
                    // For demonstration, we'll sort by name in reverse
                    const recentA = a.dataset.tag || a.textContent;
                    const recentB = b.dataset.tag || b.textContent;
                    return recentB.localeCompare(recentA);
                    
                default:
                    return 0;
            }
        });
        
        // Re-append sorted elements
        tags.forEach(tag => container.appendChild(tag));
        
        // Re-apply animations
        if (currentView === 'grid') {
            initAnimations();
        }
    }
    
    function addSearchHighlighting() {
        const style = document.createElement('style');
        style.textContent = `
            .search-match {
                position: relative;
                overflow: hidden;
            }
            
            .search-match::after {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(59, 130, 246, 0.3), transparent);
                animation: searchHighlight 2s ease-in-out infinite;
            }
            
            @keyframes searchHighlight {
                0% { left: -100%; }
                50% { left: 100%; }
                100% { left: -100%; }
            }
            
            .tag-action.liked {
                animation: heartbeat 0.6s ease-in-out;
                background: #EC4899 !important;
                color: white !important;
            }
            
            @keyframes heartbeat {
                0%, 100% { transform: scale(1); }
                25% { transform: scale(1.2); }
                50% { transform: scale(1.1); }
                75% { transform: scale(1.15); }
            }
            
            .floating-heart {
                position: absolute;
                color: #EC4899;
                font-size: 16px;
                pointer-events: none;
                animation: floatingHeart 2s ease-out forwards;
                z-index: 1000;
            }
            
            @keyframes floatingHeart {
                0% {
                    transform: translateY(0) scale(1);
                    opacity: 1;
                }
                100% {
                    transform: translateY(-50px) scale(0.5);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    }
    
    function updateSearchHighlighting() {
        // Remove existing highlights
        document.querySelectorAll('.search-highlight').forEach(highlight => {
            const parent = highlight.parentNode;
            parent.replaceChild(document.createTextNode(highlight.textContent), highlight);
            parent.normalize();
        });
        
        if (searchTerm.length > 0) {
            const searchMatches = document.querySelectorAll('.search-match');
            searchMatches.forEach(match => {
                highlightText(match, searchTerm);
            });
        }
    }
    
    function highlightText(element, searchTerm) {
        const textNodes = getTextNodes(element);
        const regex = new RegExp(`(${escapeRegExp(searchTerm)})`, 'gi');
        
        textNodes.forEach(node => {
            const text = node.textContent;
            if (regex.test(text)) {
                const highlightedHTML = text.replace(regex, '<mark class="search-highlight">$1</mark>');
                const wrapper = document.createElement('span');
                wrapper.innerHTML = highlightedHTML;
                node.parentNode.replaceChild(wrapper, node);
            }
        });
    }
    
    function getTextNodes(element) {
        const textNodes = [];
        const walker = document.createTreeWalker(
            element,
            NodeFilter.SHOW_TEXT,
            null,
            false
        );
        
        let node;
        while (node = walker.nextNode()) {
            textNodes.push(node);
        }
        
        return textNodes;
    }
    
    function escapeRegExp(string) {
        return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    }
    
    function createFloatingHeart(button) {
        const heart = document.createElement('div');
        heart.className = 'floating-heart';
        heart.innerHTML = '?';
        
        const rect = button.getBoundingClientRect();
        heart.style.position = 'fixed';
        heart.style.left = rect.left + rect.width / 2 + 'px';
        heart.style.top = rect.top + rect.height / 2 + 'px';
        heart.style.transform = 'translate(-50%, -50%)';
        
        document.body.appendChild(heart);
        
        // Remove after animation
        setTimeout(() => {
            if (heart.parentNode) {
                heart.parentNode.removeChild(heart);
            }
        }, 2000);
    }
    
    function initAnimations() {
        // Intersection Observer for scroll animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate');
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });
        
        // Observe tag cards
        tagCards.forEach(card => {
            observer.observe(card);
        });
        
        // Observe stats cards
        const statCards = document.querySelectorAll('.stat-card');
        statCards.forEach(card => {
            observer.observe(card);
        });
    }
    
    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && searchInput) {
            searchInput.value = '';
            searchTerm = '';
            filterTags();
        }
        
        if (e.key === '/' && !e.ctrlKey && !e.metaKey) {
            e.preventDefault();
            if (searchInput) {
                searchInput.focus();
            }
        }
    });
    
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Performance: Debounce search
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
    
    // Replace direct search handler with debounced version
    if (searchInput) {
        searchInput.removeEventListener('input', handleSearch);
        searchInput.addEventListener('input', debounce(handleSearch, 300));
    }
});