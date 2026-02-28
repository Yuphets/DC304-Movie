import { Link,usePage } from '@inertiajs/react';



export default function Layout({ children }) {
    const { url } = usePage();

    return (
        
        <div className="min-h-screen bg-gray-100">
            <nav className="bg-white shadow-sm">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="flex justify-between h-16">
                        <div className="flex space-x-8">

<Link
    href={route('movies.index')}
    className={`inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 focus:outline-none transition duration-150 ease-in-out ${
        url === '/' || url === '/movies' 
            ? 'border-indigo-500 text-gray-900' 
            : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
    }`}
>
    All Movies
</Link>
<Link
    href={route('movies.favorites')}
    className={`inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 focus:outline-none transition duration-150 ease-in-out ${
        url === '/favorites' 
            ? 'border-indigo-500 text-gray-900' 
            : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
    }`}
>
    Favorites
</Link>
                        </div>
                    </div>
                </div>
            </nav>

            <main>
                {children}
            </main>
        </div>
    );
}