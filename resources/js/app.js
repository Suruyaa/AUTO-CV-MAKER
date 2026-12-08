import Alpine from 'alpinejs';
import { registerCvBuilder } from './cv/store';

window.Alpine = Alpine;
registerCvBuilder(Alpine);
Alpine.start();
