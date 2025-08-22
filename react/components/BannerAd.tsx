interface BannerAdProps {
  position: 'top' | 'sidebar' | 'content';
  className?: string;
}

export default function BannerAd({ position, className = '' }: BannerAdProps) {
  const getBannerSize = () => {
    switch (position) {
      case 'top':
        return 'h-24 w-full';
      case 'sidebar':
        return 'h-32 w-full';
      case 'content':
        return 'h-20 w-full';
      default:
        return 'h-24 w-full';
    }
  };

  return (
    <div className={`banner-ad ${getBannerSize()} ${className}`}>
      <div className="flex items-center justify-center h-full text-gray-500">
        <div className="text-center">
          <p className="text-sm font-medium">Espacio Publicitario</p>
          <p className="text-xs">{position === 'sidebar' ? '300x250' : '728x90'}</p>
        </div>
      </div>
    </div>
  );
}