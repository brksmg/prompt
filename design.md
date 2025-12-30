# AI Video Prompt Generator - Design Style Guide

## Design Philosophy

### Visual Language
- **Professional Cinematic Aesthetic**: Inspired by film production studios and video editing suites
- **High-Tech Minimalism**: Clean, focused interface that emphasizes functionality over decoration
- **Trust and Reliability**: Professional color palette and typography that conveys expertise in AI content generation

### Color Palette
- **Primary**: Deep Charcoal (#1a1a1a) - Professional studio background
- **Secondary**: Warm White (#f8f8f8) - Clean text and interface elements
- **Accent 1**: Cinematic Blue (#2563eb) - Interactive elements and highlights
- **Accent 2**: Teal (#0891b2) - Secondary actions and success states
- **Neutral**: Medium Gray (#6b7280) - Supporting text and borders

### Typography
- **Display Font**: "Inter" - Modern, professional sans-serif for headings
- **Body Font**: "Inter" - Consistent typography hierarchy
- **Monospace**: "JetBrains Mono" - Code blocks and technical output
- **Font Sizes**: Mobile-optimized with large readable text (16px+ body text)

## Visual Effects

### Used Libraries
- **Anime.js**: Smooth micro-interactions and form transitions
- **Splide**: Scene carousel and image galleries
- **ECharts.js**: Data visualization for scene timing and duration
- **p5.js**: Dynamic background effects and loading animations

### Animation Effects
- **Text Effects**: 
  - Character-by-character reveal for generated prompts
  - Color cycling emphasis on important labels
  - Smooth fade-in transitions for results
- **Background Effects**:
  - Subtle particle system suggesting AI processing
  - Gentle gradient flow animation
  - Loading states with cinematic progress bars

### Header Effect
- **Hero Background**: Cinematic vertical composition with AI video generation theme
- **Floating Elements**: Subtle parallax effect on hero image
- **Gradient Overlay**: Professional dark gradient for text readability

## Layout Principles

### Mobile-First Design
- Single-column layout optimized for vertical video creation workflow
- Large touch-friendly buttons and form controls
- Sticky navigation elements for easy access
- Horizontal scrolling for scene cards

### Content Hierarchy
1. **Hero Section**: App branding with total duration display
2. **Input Form**: Prominent form with real-time feedback
3. **Results Display**: Scene-by-scene output with copy functionality
4. **Export Options**: Multiple format choices for different workflows

### Interactive Elements
- **Form Controls**: Custom-styled inputs with smooth transitions
- **Copy Buttons**: Large, accessible buttons with visual feedback
- **Toggle Switches**: iOS-style switches for boolean options
- **Dropdown Menus**: Custom styled with preview descriptions

## Component Styling

### Scene Cards
- Clean white cards with subtle shadows
- Color-coded scene roles (Hook: Blue, Development: Gray, Conclusion: Teal)
- Collapsible sections to manage screen space
- Copy buttons integrated into each card

### Form Elements
- Floating labels with smooth animations
- Real-time validation feedback
- Progress indicators for multi-step processes
- Contextual help text and tooltips

### Loading States
- Skeleton screens for form submission
- Progress bars with percentage completion
- Smooth transitions between states
- Error handling with clear messaging

## Responsive Behavior

### Breakpoints
- Mobile: 320px - 768px (primary focus)
- Tablet: 768px - 1024px
- Desktop: 1024px+ (enhanced layout)

### Mobile Optimizations
- Bottom-sticky generate button
- Swipe gestures for navigation
- Large touch targets (44px minimum)
- Optimized typography scaling
- Horizontal scrolling for content cards