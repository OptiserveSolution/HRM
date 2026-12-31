import { useLayout } from '@/contexts/LayoutContext';

// Sits in the corner under the AI Assistant button on every page
export function PoweredBy() {
    const { position } = useLayout();
 return (
       <div
           dir="ltr"
           className={`pointer-events-none fixed bottom-3 z-40 print:hidden ${position === 'right' ? 'left-6' : 'right-6'}`}
       >
           <span className="bg-background/90 text-muted-foreground rounded-md px-2 py-1 text-base font-medium whitespace-nowrap">
               Powered by Optiserve.
           </span>
       </div>
   );
}
