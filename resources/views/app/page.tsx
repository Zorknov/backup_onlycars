import Link from "next/link"
import { Calendar, Camera, ShoppingBag, ArrowRight, Sparkles } from "lucide-react"

export default function HomePage() {
  return (
    <div className="pt-16 lg:pt-20">
      {/* Hero Section */}
      <section className="relative min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8">
        <div className="text-center max-w-4xl mx-auto">
          <div className="mb-8">
            <div className="inline-flex items-center space-x-2 px-4 py-2 rounded-full bg-white/5 backdrop-blur-sm border border-white/10 mb-6">
              <Sparkles size={16} className="text-white" />
              <span className="text-sm font-medium text-gray-300">Premium Automotive Community</span>
            </div>
          </div>

          <h1 className="text-4xl sm:text-6xl lg:text-7xl font-bold mb-6 leading-tight">
            <span className="bg-gradient-to-r from-white via-gray-100 to-gray-300 bg-clip-text text-transparent">
              Welcome to
            </span>
            <br />
            <span className="bg-gradient-to-r from-white to-gray-200 bg-clip-text text-transparent">OnlyCars</span>
          </h1>

          <p className="text-xl sm:text-2xl text-gray-400 mb-12 max-w-2xl mx-auto leading-relaxed">
            Experience the ultimate automotive community with exclusive events, stunning galleries, and premium
            merchandise.
          </p>

          <div className="flex flex-col sm:flex-row gap-4 justify-center items-center">
            <Link
              href="/events"
              className="group px-8 py-4 bg-white text-black rounded-full font-semibold hover:bg-gray-100 transition-all duration-300 flex items-center space-x-2"
            >
              <span>Explore Events</span>
              <ArrowRight size={20} className="group-hover:translate-x-1 transition-transform duration-300" />
            </Link>
            <Link
              href="/gallery"
              className="px-8 py-4 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full font-semibold hover:bg-white/20 transition-all duration-300"
            >
              View Gallery
            </Link>
          </div>
        </div>
      </section>

      {/* Features Section */}
      <section className="py-20 px-4 sm:px-6 lg:px-8">
        <div className="max-w-7xl mx-auto">
          <div className="text-center mb-16">
            <h2 className="text-3xl sm:text-4xl lg:text-5xl font-bold mb-6">
              <span className="bg-gradient-to-r from-white to-gray-300 bg-clip-text text-transparent">
                What We Offer
              </span>
            </h2>
            <p className="text-xl text-gray-400 max-w-2xl mx-auto">
              Discover our premium automotive experiences designed for enthusiasts like you.
            </p>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
            <FeatureCard
              icon={Calendar}
              title="Exclusive Events"
              description="Join premium automotive events, meets, and experiences with fellow enthusiasts."
              href="/events"
            />
            <FeatureCard
              icon={Camera}
              title="Stunning Gallery"
              description="Browse our curated collection of automotive photography and documentation."
              href="/gallery"
            />
            <FeatureCard
              icon={ShoppingBag}
              title="Premium Merchandise"
              description="Shop exclusive OnlyCars merchandise and automotive accessories."
              href="/merchandise"
            />
          </div>
        </div>
      </section>
    </div>
  )
}

function FeatureCard({
  icon: Icon,
  title,
  description,
  href,
}: {
  icon: any
  title: string
  description: string
  href: string
}) {
  return (
    <Link href={href} className="group">
      <div className="h-full p-8 rounded-3xl bg-white/5 backdrop-blur-sm border border-white/10 hover:bg-white/10 hover:border-white/20 transition-all duration-300">
        <div className="w-16 h-16 rounded-2xl bg-white/10 backdrop-blur-sm border border-white/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
          <Icon size={32} className="text-white" />
        </div>
        <h3 className="text-2xl font-bold mb-4 text-white">{title}</h3>
        <p className="text-gray-400 leading-relaxed">{description}</p>
        <div className="mt-6 flex items-center text-white group-hover:translate-x-2 transition-transform duration-300">
          <span className="font-medium">Learn more</span>
          <ArrowRight size={20} className="ml-2" />
        </div>
      </div>
    </Link>
  )
}
