import { toast } from '@/components/custom-toast';
import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { router } from '@inertiajs/react';
import { useEffect, useState } from 'react';
import { useTranslation } from 'react-i18next';

interface CompanyLogoModalProps {
    isOpen: boolean;
    onClose: () => void;
    company: { id: number; name: string; logo?: string } | null;
}

export default function CompanyLogoModal({ isOpen, onClose, company }: CompanyLogoModalProps) {
    const { t } = useTranslation();
    const [file, setFile] = useState<File | null>(null);
    const [preview, setPreview] = useState('');
    const [isSaving, setIsSaving] = useState(false);

    useEffect(() => {
        setFile(null);
    }, [isOpen]);

    useEffect(() => {
        if (!file) {
            setPreview('');
            return;
        }
        const url = URL.createObjectURL(file);
        setPreview(url);
        return () => URL.revokeObjectURL(url);
    }, [file]);

    if (!company) return null;

    const options = {
        preserveScroll: true,
        onStart: () => setIsSaving(true),
        onFinish: () => setIsSaving(false),
        onSuccess: (page: any) => {
            if (page.props.flash.error) {
                toast.error(t(page.props.flash.error));
                return;
            }
            if (page.props.flash.success) toast.success(t(page.props.flash.success));
            onClose();
        },
        onError: (errors: Record<string, string>) => toast.error(Object.values(errors).join(', ')),
    };

    return (
        <Dialog open={isOpen} onOpenChange={(open) => !open && onClose()}>
            <DialogContent className="sm:max-w-md">
                <DialogHeader>
                    <DialogTitle>
                        {t('Company Logo')}: {company.name}
                    </DialogTitle>
                    <DialogDescription>{t('Shown to this company and all of its HR, managers and employees.')}</DialogDescription>
                </DialogHeader>

                <div className="flex h-24 items-center justify-center rounded-md border p-3">
                    <img src={preview || company.logo} alt={company.name} className="max-h-full max-w-full object-contain" />
                </div>

                <Input type="file" accept="image/png,image/jpeg,image/webp,image/gif" onChange={(e) => setFile(e.target.files?.[0] ?? null)} />
                <p className="text-muted-foreground text-xs">{t('PNG, JPG, WEBP or GIF, up to 2MB.')}</p>

                <DialogFooter>
                    <Button variant="outline" disabled={isSaving} onClick={() => router.delete(route('companies.logo.remove', company.id), options)}>
                        {t('Use default logo')}
                    </Button>
                    <Button disabled={!file || isSaving} onClick={() => router.post(route('companies.logo.update', company.id), { logo: file }, options)}>
                        {t('Save')}
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    );
}
