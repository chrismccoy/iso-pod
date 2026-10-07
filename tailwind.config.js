module.exports = {
    content: [
        "./*.php",
        "./template-parts/**/*.php",
        "./template-pages/**/*.php",
        "./inc/**/*.php",
        "./assets/js/**/*.js",
    ],
    theme: {
        extend: {
            colors: {
                paper: "#f0f4ff",
                isotop: "#7c9dff",
                isoleft: "#4a6fe8",
                isoright: "#2a4db5",
                acctop: "#a78bfa",
                accleft: "#7c3aed",
                accright: "#5b21b6",
                edge: "#1B3285",
                mist: "#DCE3FB",
                lilac: "#ECE6FD",
                "lilac-line": "#D8CCFB",
                highlight: "#E4DBFE",
                codebg: "#1E2A5A",
                periwinkle: "#93AFFF",
                codeline: "#6B7AB8",
                codecomment: "#8A97C9",
                screen: "#101a3f",
            },
            fontFamily: {
                sans: ['"IBM Plex Sans"', "Inter", "ui-sans-serif", "system-ui", "sans-serif"],
                display: ['"IBM Plex Sans"', "Inter", "ui-sans-serif", "system-ui", "sans-serif"],
                mono: ['"JetBrains Mono"', "ui-monospace", "SFMono-Regular", "Menlo", "Monaco", "Consolas", "monospace"],
            },
            borderRadius: {
                sharp: "8px",
                panel: "12px",
            },
            boxShadow: {
                "iso-card": "-6px 6px 0 #2a4db5,-4px 4px 0 #4a6fe8",
                "iso-card-hover": "-8px 8px 0 #2a4db5,-6px 6px 0 #4a6fe8",
                "iso-btn": "-4px 4px 0 #2a4db5",
                "iso-btn-hover": "-6px 6px 0 #2a4db5",
                "iso-deep": "-4px 4px 0 #1e3a8a",
                "page-num": "-3px 3px 0 #2a4db5",
                "iso-violet": "-6px 6px 0 #5b21b6",
                "iso-violet-sm": "-3px 3px 0 #5b21b6",
                "iso-step": "-3px 3px 0 #7c3aed",
                "iso-press": "-3px 3px 0 #1B3285",
                "iso-tag": "-8px 8px 0 #2a4db5,-5px 5px 0 #7c3aed",
            },
            maxWidth: {
                content: "1280px",
                reading: "860px",
            },
            fontSize: {
                hero: ["clamp(2.25rem, 5.5vw, 4rem)", { lineHeight: "1.02", letterSpacing: "-0.025em" }],
                wordmark: ["17px", { lineHeight: "1", letterSpacing: "-0.01em" }],
            },
            spacing: {
                sidebar: "16rem",
                masthead: "4rem",
            },
            backgroundImage: {
                "iso-grid":
                    "linear-gradient(60deg,#c7d2fe 1px,transparent 1px),linear-gradient(120deg,#c7d2fe 1px,transparent 1px)",
                "tone-cyan": "linear-gradient(135deg, #7c9dff 0%, #4a6fe8 100%)",
                "tone-pink": "linear-gradient(135deg, #a78bfa 0%, #7c3aed 100%)",
                "tone-zinc": "linear-gradient(60deg,#c7d2fe 1px,transparent 1px),linear-gradient(120deg,#c7d2fe 1px,transparent 1px)",
                "tone-deep": "linear-gradient(135deg, #4a6fe8 0%, #2a4db5 100%)",
            },
            transitionDuration: {
                DEFAULT: "150ms",
            },
        },
    },
    corePlugins: {
        container: false,
    },
    plugins: [],
};
