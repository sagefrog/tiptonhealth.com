/*
 * Import the main css file
 * Import all the TypeScript files that are needed for the theme.
 */

// Import the main CSS file
import '../styles/main.scss';

// Build the main TS file
// ... other TS files imports
import './modules/example.ts';
import { initSfResourcesCardsGrid } from './widgets/resources-cards-grid';

initSfResourcesCardsGrid();
