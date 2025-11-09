<style>
    body { font-family: 'Inter', sans-serif; }
    
    /* Animations personnalisées */
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }
    
    @keyframes pulse-glow {
        0%, 100% { box-shadow: 0 0 20px rgba(16, 185, 129, 0.4); }
        50% { box-shadow: 0 0 40px rgba(16, 185, 129, 0.8); }
    }
    
    @keyframes slide-up {
        from { opacity: 0; transform: translateY(50px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes gradient-shift {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }
    
    .animate-float { animation: float 6s ease-in-out infinite; }
    .animate-pulse-glow { animation: pulse-glow 2s ease-in-out infinite; }
    .animate-slide-up { animation: slide-up 0.8s ease-out forwards; }
    .animate-gradient { animation: gradient-shift 8s ease infinite; background-size: 200% 200%; }
    
    /* Glassmorphism */
    .glass {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .glass-dark {
        background: rgba(0, 0, 0, 0.2);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    /* Néomorphisme */
    .neomorph {
        background: linear-gradient(145deg, #f0f0f0, #cacaca);
        box-shadow: 20px 20px 60px #bebebe, -20px -20px 60px #ffffff;
    }
    
    .neomorph-inset {
        background: linear-gradient(145deg, #cacaca, #f0f0f0);
        box-shadow: inset 20px 20px 60px #bebebe, inset -20px -20px 60px #ffffff;
    }
    
    /* Parallax */
    .parallax {
        transform: translateZ(0);
        will-change: transform;
    }
    
    /* Hover effects avancés */
    .hover-3d {
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    
    .hover-3d:hover {
        transform: perspective(1000px) rotateX(10deg) rotateY(10deg) translateZ(20px);
    }
    
    /* Grid patterns */
    .grid-pattern {
        background-image: 
            linear-gradient(rgba(16, 185, 129, 0.1) 1px, transparent 1px),
            linear-gradient(90deg, rgba(16, 185, 129, 0.1) 1px, transparent 1px);
        background-size: 50px 50px;
    }
</style>