/* Basic button styles */
button {
    background-color: #000; /* Black background */
    color: #fff; /* White text */
    border: none; /* Remove default border */
    padding: 10px 20px; /* Padding around text */
    font-size: 16px; /* Font size */
    cursor: pointer; /* Pointer cursor on hover */
    border-radius: 5px; /* Rounded corners */
    transition: background-color 0.3s ease, transform 0.2s ease; /* Smooth transitions */
}

/* Hover effect */
button:hover {
    background-color: #444; /* Dark gray on hover */
}

/* Active state */
button:active {
    transform: scale(0.95); /* Slightly shrink on click */
}

/* Outline button */
button.outline {
    background-color: transparent; /* Transparent background */
    border: 2px solid #000; /* Black border */
    color: #000; /* Black text */
}

/* Outline button hover effect */
button.outline:hover {
    background-color: #000; /* Black background on hover */
    color: #fff; /* White text on hover */
}

/* Secondary button style */
button.secondary {
    background-color: #007bff; /* Blue background */
    color: #fff; /* White text */
}

/* Secondary button hover effect */
button.secondary:hover {
    background-color: #0056b3; /* Darker blue on hover */
}

/* Disabled button style */
button:disabled {
    background-color: #ccc; /* Gray background */
    color: #666; /* Dark gray text */
    cursor: not-allowed; /* Not allowed cursor */
}
